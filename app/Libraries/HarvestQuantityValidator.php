<?php

namespace App\Libraries;

use InvalidArgumentException;

final class HarvestQuantityValidator
{
    public static function exceedsHarvest(string|int|float $requested, string|int|float $alreadySold, string|int|float $harvested): bool
    {
        $values = [
            self::decimalParts($requested),
            self::decimalParts($alreadySold),
            self::decimalParts($harvested),
        ];
        $scale = max(array_map(static fn (array $parts): int => strlen($parts[1]), $values));

        $requestedValue = self::scaledInteger($values[0], $scale);
        $soldValue = self::scaledInteger($values[1], $scale);
        $harvestedValue = self::scaledInteger($values[2], $scale);

        return self::compareIntegers(self::addIntegers($requestedValue, $soldValue), $harvestedValue) > 0;
    }

    private static function decimalParts(string|int|float $value): array
    {
        $decimal = (string) $value;
        if (! preg_match('/\A\d+(?:\.\d+)?\z/', $decimal)) {
            throw new InvalidArgumentException('Quantity must be a non-negative decimal value.');
        }

        $parts = explode('.', $decimal, 2);

        return [ltrim($parts[0], '0') ?: '0', $parts[1] ?? ''];
    }

    private static function scaledInteger(array $parts, int $scale): string
    {
        return ltrim($parts[0] . str_pad($parts[1], $scale, '0'), '0') ?: '0';
    }

    private static function addIntegers(string $left, string $right): string
    {
        $result = '';
        $carry = 0;
        $leftIndex = strlen($left) - 1;
        $rightIndex = strlen($right) - 1;

        while ($leftIndex >= 0 || $rightIndex >= 0 || $carry > 0) {
            $sum = $carry;
            if ($leftIndex >= 0) {
                $sum += (int) $left[$leftIndex--];
            }
            if ($rightIndex >= 0) {
                $sum += (int) $right[$rightIndex--];
            }

            $result = (string) ($sum % 10) . $result;
            $carry = intdiv($sum, 10);
        }

        return ltrim($result, '0') ?: '0';
    }

    private static function compareIntegers(string $left, string $right): int
    {
        $left = ltrim($left, '0') ?: '0';
        $right = ltrim($right, '0') ?: '0';

        if (strlen($left) !== strlen($right)) {
            return strlen($left) <=> strlen($right);
        }

        return strcmp($left, $right) <=> 0;
    }
}
