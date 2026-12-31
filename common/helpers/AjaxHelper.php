<?php

declare(strict_types=1);

namespace common\helpers;

use yii\web\Request;

final class AjaxHelper
{

    /**
     * Gets an integer POST parameter with optional validation.
     * @param Request $request The request object
     * @param string $key The POST parameter name
     * @param int|null $default Default value if parameter is missing
     * @param int|null $min Minimum allowed value (null for no minimum)
     * @param int|null $max Maximum allowed value (null for no maximum)
     * @return int|null The validated integer, or null if invalid
     */
    public static function getPostedInt(Request $request, string $key, ?int $default = null, ?int $min = null, ?int $max = null): ?int
    {
        return self::intValue($request->post($key), $default, $min, $max);
    }

    /**
     * Gets a boolean POST parameter with optional default.
     * Accepted truthy values: 1, "1", true, "true", "on", "yes".
     * Accepted falsy values: 0, "0", false, "false", "off", "no", "".
     * @param Request $request The request object
     * @param string $key The POST parameter name
     * @param bool|null $default Default value if parameter is missing
     * @return bool|null The validated boolean, or null if invalid
     */
    public static function getPostedBool(Request $request, string $key, ?bool $default = null): ?bool
    {
        return self::boolValue($request->post($key), $default);
    }

    /**
     * Gets an integer GET (query string) parameter with optional validation.
     * @param Request $request The request object
     * @param string $key The GET parameter name
     * @param int|null $default Default value if parameter is missing
     * @param int|null $min Minimum allowed value (null for no minimum)
     * @param int|null $max Maximum allowed value (null for no maximum)
     * @return int|null The validated integer, or null if invalid
     */
    public static function getQueryInt(Request $request, string $key, ?int $default = null, ?int $min = null, ?int $max = null): ?int
    {
        return self::intValue($request->get($key), $default, $min, $max);
    }

    /**
     * Gets a boolean GET (query string) parameter with optional default.
     * Accepted truthy values: 1, "1", true, "true", "on", "yes".
     * Accepted falsy values: 0, "0", false, "false", "off", "no", "".
     * @param Request $request The request object
     * @param string $key The GET parameter name
     * @param bool|null $default Default value if parameter is missing
     * @return bool|null The validated boolean, or null if invalid
     */
    public static function getQueryBool(Request $request, string $key, ?bool $default = null): ?bool
    {
        return self::boolValue($request->get($key), $default);
    }

    /**
     * Validates a raw parameter value as an integer.
     * @param mixed $value The raw parameter value
     * @param int|null $default Default value if the parameter is missing
     * @param int|null $min Minimum allowed value (null for no minimum)
     * @param int|null $max Maximum allowed value (null for no maximum)
     * @return int|null The validated integer, or null if invalid
     */
    private static function intValue(mixed $value, ?int $default, ?int $min, ?int $max): ?int
    {
        if ($value === null) {
            return $default;
        }
        return self::validateIntValue($value, $min, $max);
    }

    /**
     * Validates a non-null raw parameter value as an integer, rejecting
     * booleans, floats and arrays that filter_var() would otherwise coerce.
     * @param mixed $value The raw parameter value
     * @param int|null $min Minimum allowed value (null for no minimum)
     * @param int|null $max Maximum allowed value (null for no maximum)
     * @return int|null The validated integer, or null if invalid
     */
    private static function validateIntValue(mixed $value, ?int $min, ?int $max): ?int
    {
        if (!is_int($value) && !is_string($value)) {
            return null;
        }
        $validated = filter_var($value, FILTER_VALIDATE_INT, self::buildIntFilterOptions($min, $max));
        return $validated === false ? null : $validated;
    }

    /**
     * Validates a raw parameter value as a boolean.
     * @param mixed $value The raw parameter value
     * @param bool|null $default Default value if the parameter is missing
     * @return bool|null The validated boolean, or null if invalid
     */
    private static function boolValue(mixed $value, ?bool $default): ?bool
    {
        if ($value === null) {
            return $default;
        }
        if (!is_scalar($value)) {
            return null;
        }
        return filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    }

    /**
     * Builds filter options for integer validation.
     * @param int|null $min Minimum allowed value
     * @param int|null $max Maximum allowed value
     * @return array<string, mixed>
     */
    private static function buildIntFilterOptions(?int $min, ?int $max): array
    {
        $options = [];
        if ($min !== null) {
            $options['options']['min_range'] = $min;
        }
        if ($max !== null) {
            $options['options']['max_range'] = $max;
        }
        return $options;
    }
}
