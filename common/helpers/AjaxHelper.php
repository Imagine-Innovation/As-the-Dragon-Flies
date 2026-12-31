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
        $value = $request->post($key);
        if ($value === null) {
            return $default;
        }
        if (!is_scalar($value)) {
            return null;
        }
        $options = self::buildIntFilterOptions($min, $max);
        if (filter_var($value, FILTER_VALIDATE_INT, $options) === false) {
            return null;
        }
        return (int) $value;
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
