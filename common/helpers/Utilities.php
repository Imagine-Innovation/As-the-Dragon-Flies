<?php
/**
 * Utility Helper Class
 *
 * This class provides helper methods for common formatting and image handling operations
 * used throughout the application.
 *
 * @package common\helpers
 * @author François Gros
 * @version 1.0
 * @since 2024-11-01
 */

namespace common\helpers;

use common\helpers\WebResourcesHelper;
use common\models\Quest;
use Yii;
use yii\helpers\Html;
use yii\helpers\Inflector;

final class Utilities extends Html
{

    /**
     * Trims the input string to a specified maximum length, adding ellipsis
     * if necessary.
     *
     * This function trims the input string to the specified maximum length.
     * If the string is longer than the maximum length, it is truncated and
     * ellipsis are added. The function tries to break at a space to avoid
     * cutting words in half.
     *
     * @param string $inputString The string to be trimmed.
     * @param int $maxLength The maximum length of the trimmed string,
     *                       default is 250 characters.
     * @return string The trimmed string with ellipsis if it was truncated.
     */
    public static function trim($inputString, $maxLength = 250)
    {
        // If the input string is empty, return an empty string
        if (!$inputString) {
            return '';
        }

        // If the length of the input string is less than or equal to the
        // maximum length, return the string as is
        if (mb_strlen($inputString) <= $maxLength) {
            return $inputString;
        }

        // Find the position of the first space in the input string
        $firstSpace = mb_strpos($inputString, ' ');
        if ($firstSpace > $maxLength) {
            // If the first space is beyond the maximum length, cut the string
            // from the first space and add ellipsis
            return mb_substr($inputString, 0, $firstSpace - 1) . '...';
        }

        // Trim the string to the maximum length
        $trimmed = mb_substr($inputString, 0, $maxLength);

        // Find the position of the last space within the trimmed portion
        $lastSpace = mb_strrpos($trimmed, ' ');

        // If a space is found, trim to that position, otherwise use the
        // original trimmed string
        $trim = $lastSpace !== false ? mb_substr($trimmed, 0, $lastSpace) : $trimmed;

        // Add ellipsis to indicate the string was truncated
        return $trim . '...';
    }

    /**
     * Generates a v7 UUID (RFC 9562) identifier
     *
     * tttttttt-tttt-7rrr-vrrr-rrrrrrrrrrrr
     * └─ 48 bits ─┘  │└12┘  │└──── 62 bits ────┘
     *    temps       v7  var (8/9/a/b)
     *
     * @param int|null $timestamp
     * @return string
     */
    public static function uuidV7(?int $timestamp = null): string
    {
        $timestamp ??= (int) (microtime(true) * 1000);

        $random = random_bytes(10);

        $part1 = sprintf('%08x', $timestamp >> 16);
        $part2 = sprintf('%04x', $timestamp & 0xFFFF);

        $part3 = sprintf(
                '7%03x',
                ((ord($random[0]) << 8) | ord($random[1])) & 0x0FFF
        );

        $part4 = sprintf(
                '%04x',
                (((ord($random[2]) << 8) | ord($random[3])) & 0x3FFF) | 0x8000
        );

        $part5 = bin2hex(substr($random, 4, 6));

        return "{$part1}-{$part2}-{$part3}-{$part4}-{$part5}";
    }

    /**
     *
     * @param string[] $paragraphs
     * @return string
     */
    public static function formatMultiLine(array $paragraphs): string
    {
        $lines = array_map(fn($p) => "<p class='text-muted'>" . Html::encode($p) . '</p>', $paragraphs);
        return implode("\n", $lines);
    }

    /**
     * Generates the appropriate image path based on context and quest state
     *
     * If in context mode and quest exists, returns story-specific image path.
     * Otherwise returns a path to either a specified image or random placeholder.
     *
     * @param string|null $imageFile Optional specific image filename
     * @param bool $isContext Whether to consider quest context
     * @return string Path to the image file
     */
    public static function toolImage(?string $imageFile, bool $isContext): string
    {
        $questId = Yii::$app->session->get('questId');

        // Handle context-specific story images
        if ($isContext && $questId) {
            $quest = Quest::findOne($questId);
            $storyRoot = WebResourcesHelper::storyRootPath($quest->story_id);
            // Return story-specific image if available
            if ($quest->image) {
                return "{$storyRoot}/img/{$quest->image}";
            }
        }

        // Generate path for regular or random placeholder image
        $fileName = $imageFile ?? random_int(1, 8) . '.jpg';
        $imgPath = WebResourcesHelper::imagePath();
        return "{$imgPath}/sm/{$fileName}";
    }

    /**
     * Extracts and returns the class name of the provided object in lowercase.
     *
     * This function takes a model or controller instance, extracts its class name,
     * and returns it in lowercase.
     * If the provided parameter is not an object, it returns null.
     *
     * @param mixed $object The object from which to extract the class name.
     * @return string|null The lowercase class name of the object, or null
     *                     if the parameter is not an object.
     */
    public static function getController(mixed $object): ?string
    {
        // Check if the provided model is an instance of a class
        if (is_object($object)) {
            // Extract the full class name of the model including its namespace
            $path = explode("\\", get_class($object));
            // Move the internal pointer to the end of the array
            end($path);
            // Return the class name in lowercase
            return Inflector::camel2id(current($path));
        }

        // If the provided parameter is not an object, return null
        return null;
    }

    /**
     *
     * @param array<string, mixed>|null $attributes
     * @return string
     */
    public static function formatAttributes(?array $attributes): string
    {
        if (!$attributes) {
            return '';
        }
        $params = [];
        foreach ($attributes as $attribute => $value) {
            if (is_integer($value)) {
                $intValue = (int) $value;
                $params[] = "{$attribute}={$intValue}";
            } elseif (is_string($value)) {
                $strValue = Html::encode((string) $value);
                $params[] = "{$attribute}=\"{$strValue}\"";
            }

            // otherwise, ignore this attribute
        }
        return implode(' ', $params);
    }
}
