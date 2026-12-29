<?php

namespace App\Repositories\TrackingVisit;

use App\Repositories\IWriteableModelRepository;
use Illuminate\Support\Collection;

/**
 * Interface ITrackingVisitRepository
 *
 * Defines analytic queries for tracking visits.
 */
interface ITrackingVisitRepository extends IWriteableModelRepository
{
    /**
     * Get total number of visits.
     *
     * @return int
     */
    public function getTotalVisits(): int;

    /**
     * Get number of unique visits.
     *
     * @return int
     */
    public function getUniqueVisits(): int;

    /**
     * Get number of visits grouped by source.
     *
     * @return Collection
     */
    public function getVisitsBySource(): Collection;

    /**
     * Get number of visits grouped by device type.
     *
     * @return Collection
     */
    public function getVisitsByDevice(): Collection;

    /**
     * Get number of visits in the last 7 days.
     *
     * @return int
     */
    public function getVisitsLastWeek(): int;

    /**
     * Get top 10 referrer URLs by visit count.
     *
     * @return Collection
     */
    public function getTopReferrers(): Collection;

    /**
     * Checks if an IP address has already been recorded for the current day.
     *
     * @param string $ip
     * @return bool
     */
    public function isUniqueForIpToday(string $ip): bool;
}
