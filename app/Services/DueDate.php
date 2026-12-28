<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use InvalidArgumentException;

class DueDate
{
    /** Dates are 'Y-m-d' strings. */
    public static function next(string $lastDone, int $value, string $type): string
    {
        $date = CarbonImmutable::parse($lastDone);

        $next = match ($type) {
            'days' => $date->addDays($value),
            'weeks' => $date->addWeeks($value),
            'months' => $date->addMonthsNoOverflow($value),
            default => throw new InvalidArgumentException("Unknown interval: $type"),
        };

        return $next->toDateString();
    }

    public static function status(string $due, string $today, int $soonDays = 7): string
    {
        if ($due < $today) {
            return 'overdue';
        }

        $limit = CarbonImmutable::parse($today)->addDays($soonDays)->toDateString();

        return $due <= $limit ? 'due_soon' : 'upcoming';
    }
}