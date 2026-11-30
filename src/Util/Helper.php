<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Util;

use BackedEnum;
use TypeError;

final class Helper
{
    public static function toHttpQuery(string|array $params): string
    {
        if ($params === '' || $params === []) {
            return '';
        }
        if (is_string($params)) {
            return '?' . ltrim($params, '?');
        }
        $params = array_map(static function (mixed $value): mixed {
            return $value === null ? 'null' : $value;
        }, $params);
        return '?' . http_build_query($params, '', '&');
    }

    public static function getenv(string $name): ?string
    {
        if (isset($_SERVER[$name]) && is_scalar($_SERVER[$name])) {
            return (string) $_SERVER[$name];
        }

        if (PHP_SAPI === 'cli') {
            $value = getenv($name);
            if ($value !== false && $value !== '') {
                return $value;
            }
        }

        return null;
    }

    public static function jsonEncode(mixed $content, int $flags = 0, int $depth = 512): ?string
    {
        if ($depth < 1) {
            return null;
        }
        $json = json_encode($content, $flags, $depth);
        if (JSON_ERROR_NONE === json_last_error() && false !== $json) {
            return $json;
        }
        return null;
    }

    /**
     * @return array<mixed>
     */
    public static function jsonDecode(
        string $json,
        bool $associative = true,
        int $depth = 512,
        int $flags = 0
    ): array {
        if ($depth < 1) {
            return [];
        }
        $decoded = json_decode($json, $associative, $depth, $flags);
        if (JSON_ERROR_NONE === json_last_error() && is_array($decoded)) {
            return $decoded;
        }

        return [];
    }

    /**
     * @return array<int, array<int, string>>|null
     */
    public static function toArrayMatrix(string $identityMatrixString): ?array
    {
        if ($identityMatrixString === '') {
            return null;
        }

        $identityMatrixString = str_replace(['[', ']', ' '], ['', '', ''], $identityMatrixString);

        $parts = explode(',', $identityMatrixString);
        if (count($parts) !== 9) {
            return null;
        }

        return array_chunk($parts, 3);
    }

    /**
     * Parses either a Figma 2D transform matrix array or a legacy 9-element matrix string.
     *
     * @return array<int, array<int, int|float|string>>|null
     */
    public static function toTransformMatrix(mixed $value): ?array
    {
        if (in_array($value, [null, false, '', '0', 0, 0.0, []], true)) {
            return null;
        }

        if (is_array($value)) {
            $matrix = [];
            foreach ($value as $row) {
                $rowArray = self::asArray($row);
                $numRow   = [];
                foreach ($rowArray as $cell) {
                    $numRow[] = self::asNumber($cell);
                }
                $matrix[] = $numRow;
            }

            return $matrix;
        }

        return self::toArrayMatrix(self::asString($value));
    }

    public static function makeInteger(mixed $value, int|float|null $default = null): int|float|null
    {
        if (is_numeric($value)) {
            return is_int($value) ? $value : floatval($value);
        }
        return $default;
    }

    public static function makeBoolean(mixed $value, ?bool $default = null): ?bool
    {
        if (is_bool($value)) {
            return $value;
        }
        if (is_string($value)) {
            $value = trim($value);
            if ($value === 'true') {
                return true;
            }
            if ($value === 'false') {
                return false;
            }
        }
        return $default;
    }

    /**
     * @template T of object
     * @param class-string<T>|'' $class
     * @return array<int|string, T>|null
     */
    public static function makeArrayOfObjects(mixed $data, string $class, bool $preserveKeys = false): ?array
    {
        if (!is_array($data) || $data === [] || $class === '') {
            return null;
        }

        $array = [];
        foreach ($data as $key => $sub) {
            $obj = self::makeObject($sub, $class);
            if ($obj === null) {
                continue;
            }
            if (!$preserveKeys) {
                $array[] = $obj;
            } else {
                $array[$key] = $obj;
            }
        }

        return $array !== [] ? $array : null;
    }

    /**
     * @template T of object
     * @param class-string<T>|'' $class
     * @return T|null
     */
    public static function makeObject(mixed $data, string $class): ?object
    {
        if (!is_array($data) || $data === [] || $class === '' || !class_exists($class)) {
            return null;
        }

        $build     = new $class($data);
        $classVars = get_object_vars($build);
        foreach ($classVars as $var) {
            if (($var !== null && $var !== false && $var !== '' && $var !== [] && $var !== 0 && $var !== 0.0) || is_int($var) || is_float($var)) {
                return $build;
            }
        }
        return null;
    }

    public static function makeFromEnum(?string $data, string $class, ?string $default = null): ?string
    {
        if ($data === null || $data === '' || $class === '' || !enum_exists($class)) {
            return $default;
        }
        if (!is_subclass_of($class, BackedEnum::class)) {
            return $default;
        }
        $value = $class::tryFrom($data);
        if ($value === null) {
            return $default;
        }
        return is_string($value->value) ? $value->value : (string) $value->value;
    }

    public static function asString(mixed $value): string
    {
        if (!is_string($value)) {
            throw new TypeError('Expected string, got ' . get_debug_type($value));
        }

        return $value;
    }

    public static function asNullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return self::asString($value);
    }

    public static function asNumber(mixed $value, int|float|null $default = null): int|float
    {
        if ($value === null && $default !== null) {
            return $default;
        }

        if (!is_int($value) && !is_float($value)) {
            throw new TypeError('Expected int|float, got ' . get_debug_type($value));
        }

        return $value;
    }

    public static function asNullableNumber(mixed $value): int|float|null
    {
        if ($value === null) {
            return null;
        }

        return self::asNumber($value);
    }

    public static function asNullableScalar(mixed $value): string|int|float|null
    {
        if ($value === null) {
            return null;
        }

        if (!is_string($value) && !is_int($value) && !is_float($value)) {
            throw new TypeError('Expected string|int|float|null, got ' . get_debug_type($value));
        }

        return $value;
    }

    /**
     * @return array<mixed>
     */
    public static function asArray(mixed $value): array
    {
        if (!is_array($value)) {
            throw new TypeError('Expected array, got ' . get_debug_type($value));
        }

        return $value;
    }

    /**
     * @return array<mixed>|null
     */
    public static function asNullableArray(mixed $value): ?array
    {
        if ($value === null) {
            return null;
        }

        return self::asArray($value);
    }

    /**
     * @return array<string>|null
     */
    public static function asNullableStringArray(mixed $value): ?array
    {
        $items = self::asNullableArray($value);
        if ($items === null) {
            return null;
        }

        $result = [];
        foreach ($items as $key => $item) {
            $result[$key] = self::asString($item);
        }

        return $result;
    }

    /**
     * @return array<int|float>|null
     */
    public static function asNullableNumberArray(mixed $value): ?array
    {
        $items = self::asNullableArray($value);
        if ($items === null) {
            return null;
        }

        $result = [];
        foreach ($items as $key => $item) {
            $result[$key] = self::asNumber($item);
        }

        return $result;
    }
}
