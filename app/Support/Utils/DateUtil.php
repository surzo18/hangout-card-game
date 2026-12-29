<?php

namespace App\Support\Utils;

use Carbon\Carbon;

class DateUtil
{
    /**
     * Get the number of full days since the given date.
     *
     * @param Carbon $date The reference date.
     * @return int Number of full days since the given date.
     */
    public static function daysSince(Carbon $date): int
    {
        return $date->diffInDays(now());
    }

    /**
     * Check if the given date is older than a given number of days.
     *
     * @param Carbon $date The date to check.
     * @param int $days The number of days threshold.
     * @return bool True if the date is older than given days, false otherwise.
     */
    public static function isOlderThan(Carbon $date, int $days): bool
    {
        return self::daysSince($date) > $days;
    }

    /**
     * Check if the given date is exactly today (zero days old).
     *
     * @param Carbon $date The date to check.
     * @return bool True if the date is from today.
     */
    public static function isToday(Carbon $date): bool
    {
        return self::daysSince($date) === 0;
    }
}
