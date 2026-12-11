<?php

declare(strict_types=1);

namespace backend\components;

/**
 * Splits a SQL dump file into individual executable statements.
 *
 * Handles single quotes, double quotes and backtick identifiers (with
 * backslash escapes and doubled quotes), line comments (`-- ` and `#`) and
 * block comments. Conditional comments (`/*! ... *\/` and `/*!M! ... *\/`)
 * are kept inside their statement: they are executable SQL, unlike plain
 * comments. Statements that contain only comments or whitespace are dropped.
 */
final class SqlDumpSplitter
{

    /**
     * @param string $sql raw dump content
     * @return string[] list of statements, in file order
     */
    public static function split(string $sql): array
    {
        $statements = [];
        $current = '';
        $hasContent = false;
        $i = 0;
        $length = strlen($sql);

        while ($i < $length) {
            $i = self::consumeToken($sql, $i, $length, $current, $hasContent, $statements);
        }

        if ($hasContent) {
            $statements[] = $current;
        }

        return $statements;
    }

    /**
     * Consumes the token starting at `$i` and returns the next scan position.
     *
     * @param string $sql raw dump content
     * @param int $i current scan position
     * @param int $length length of `$sql`
     * @param string $current statement buffer being accumulated (by reference)
     * @param bool $hasContent whether `$current` holds executable SQL (by reference)
     * @param string[] $statements statements collected so far (by reference)
     * @return int next scan position
     */
    private static function consumeToken(
            string $sql,
            int $i,
            int $length,
            string &$current,
            bool &$hasContent,
            array &$statements,
    ): int {
        $char = $sql[$i];

        if (self::isQuote($char)) {
            return self::consumeQuotedSection($sql, $i, $length, $char, $current, $hasContent);
        }

        if (self::isLineCommentStart($sql, $i, $length)) {
            return self::consumeLineComment($sql, $i, $length, $current);
        }

        if (self::isBlockCommentStart($sql, $i, $length)) {
            return self::consumeBlockComment($sql, $i, $length, $current, $hasContent);
        }

        if ($char === ';') {
            return self::endStatement($current, $hasContent, $statements, $i);
        }

        if (!ctype_space($char)) {
            $hasContent = true;
        }
        $current .= $char;

        return $i + 1;
    }

    private static function isQuote(string $char): bool
    {
        return $char === "'" || $char === '"' || $char === '`';
    }

    private static function consumeQuotedSection(
            string $sql,
            int $i,
            int $length,
            string $quote,
            string &$current,
            bool &$hasContent,
    ): int {
        $end = self::quotedSectionEnd($sql, $i, $length, $quote);
        $current .= substr($sql, $i, $end - $i);
        $hasContent = true;

        return $end;
    }

    private static function consumeLineComment(string $sql, int $i, int $length, string &$current): int
    {
        $end = self::lineCommentEnd($sql, $i, $length);
        $current .= substr($sql, $i, $end - $i);

        return $end;
    }

    private static function consumeBlockComment(
            string $sql,
            int $i,
            int $length,
            string &$current,
            bool &$hasContent,
    ): int {
        $end = self::blockCommentEnd($sql, $i, $length);
        $current .= substr($sql, $i, $end - $i);

        if (self::isConditionalCommentStart($sql, $i)) {
            $hasContent = true;
        }

        return $end;
    }

    /**
     * Closes the statement at the `;` in `$i`: emitted when it holds
     * executable SQL, always discarded from the buffer.
     *
     * @param string $current statement buffer (by reference)
     * @param bool $hasContent whether `$current` holds executable SQL (by reference)
     * @param string[] $statements statements collected so far (by reference)
     * @param int $i position of the `;`
     * @return int next scan position
     */
    private static function endStatement(string &$current, bool &$hasContent, array &$statements, int $i): int
    {
        if ($hasContent) {
            $statements[] = $current;
        }
        $current = '';
        $hasContent = false;

        return $i + 1;
    }

    private static function isBlockCommentStart(string $sql, int $i, int $length): bool
    {
        return $sql[$i] === '/' && $i + 1 < $length && $sql[$i + 1] === '*';
    }

    /**
     * MySQL treats `--` as a comment start only when followed by a
     * whitespace or control character (or the end of input).
     */
    private static function isLineCommentStart(string $sql, int $i, int $length): bool
    {
        if ($sql[$i] === '#') {
            return true;
        }

        if ($sql[$i] !== '-' || $i + 1 >= $length || $sql[$i + 1] !== '-') {
            return false;
        }

        return $i + 2 >= $length || ctype_space($sql[$i + 2]) || ord($sql[$i + 2]) < 32;
    }

    private static function lineCommentEnd(string $sql, int $i, int $length): int
    {
        while ($i < $length && $sql[$i] !== "\n") {
            $i++;
        }

        return $i < $length ? $i + 1 : $i;
    }

    private static function isConditionalCommentStart(string $sql, int $i): bool
    {
        if (strlen($sql) <= $i + 2) {
            return false;
        }

        return $sql[$i + 2] === '!' || (substr($sql, $i + 2, 2) === 'M!');
    }

    /**
     * @return int index right after the end of the comment, or the end of input
     */
    private static function blockCommentEnd(string $sql, int $i, int $length): int
    {
        $end = strpos($sql, '*/', $i + 2);

        return $end === false ? $length : $end + 2;
    }

    /**
     * @return int index right after the closing quote, or the end of input
     */
    private static function quotedSectionEnd(string $sql, int $i, int $length, string $quote): int
    {
        $escaped = $quote !== '`';
        $i++;

        while ($i < $length) {
            if ($escaped && self::isBackslashEscape($sql, $i, $length)) {
                $i += 2;
                continue;
            }

            if ($sql[$i] === $quote) {
                if ($escaped && self::isDoubledQuote($sql, $i, $length, $quote)) {
                    $i += 2;
                    continue;
                }

                return $i + 1;
            }

            $i++;
        }

        return $i;
    }

    private static function isBackslashEscape(string $sql, int $i, int $length): bool
    {
        return $sql[$i] === '\\' && $i + 1 < $length;
    }

    private static function isDoubledQuote(string $sql, int $i, int $length, string $quote): bool
    {
        return $i + 1 < $length && $sql[$i + 1] === $quote;
    }
}
