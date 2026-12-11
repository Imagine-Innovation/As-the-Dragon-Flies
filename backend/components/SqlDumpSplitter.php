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
        $length = strlen($sql);
        $i = 0;

        while ($i < $length) {
            $char = $sql[$i];

            if ($char === "'" || $char === '"' || $char === '`') {
                $end = self::quotedSectionEnd($sql, $i, $length, $char);
                $current .= substr($sql, $i, $end - $i);
                $hasContent = true;
                $i = $end;
                continue;
            }

            if (self::isLineCommentStart($sql, $i, $length)) {
                $end = self::lineCommentEnd($sql, $i, $length);
                $current .= substr($sql, $i, $end - $i);
                $i = $end;
                continue;
            }

            if ($char === '/' && $i + 1 < $length && $sql[$i + 1] === '*') {
                $end = self::blockCommentEnd($sql, $i, $length);
                $current .= substr($sql, $i, $end - $i);
                if (self::isConditionalCommentStart($sql, $i)) {
                    $hasContent = true;
                }
                $i = $end;
                continue;
            }

            if ($char === ';') {
                if ($hasContent) {
                    $statements[] = $current;
                }
                $current = '';
                $hasContent = false;
                $i++;
                continue;
            }

            if (!ctype_space($char)) {
                $hasContent = true;
            }
            $current .= $char;
            $i++;
        }

        if ($hasContent) {
            $statements[] = $current;
        }

        return $statements;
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
            $char = $sql[$i];

            if ($escaped && $char === '\\' && $i + 1 < $length) {
                $i += 2;
                continue;
            }

            if ($char === $quote) {
                if ($escaped && $i + 1 < $length && $sql[$i + 1] === $quote) {
                    $i += 2;
                    continue;
                }

                return $i + 1;
            }

            $i++;
        }

        return $i;
    }
}
