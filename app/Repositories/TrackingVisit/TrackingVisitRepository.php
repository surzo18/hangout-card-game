<?php

namespace App\Repositories\TrackingVisit;

use App\Models\TrackingVisit\TrackingVisit;
use App\Repositories\WriteableModelRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Class TrackingVisitRepository
 *
 * Analytics and reporting for visit tracking.
 */
class TrackingVisitRepository extends WriteableModelRepository implements ITrackingVisitRepository
{
    /**
     * Get the total number of visits.
     */
    public function getTotalVisits(): int
    {
        return Cache::remember('total_visits', now()->addMinutes(10), function () {
            return $this->query()->count();
        });
    }

    /**
     * Get the number of visits marked as unique.
     */
    public function getUniqueVisits(): int
    {
        return Cache::remember('unique_visits', now()->addMinutes(10), function () {
            return $this->query()
                ->where(TrackingVisit::IS_UNIQUE, true)
                ->count();
        });
    }

    /**
     * Group visit counts by source.
     */
    public function getVisitsBySource(): Collection
    {
        return Cache::remember('visits_by_source', now()->addMinutes(10), function () {
            return $this->query()
                ->select(TrackingVisit::SOURCE, DB::raw('COUNT(*) as count'))
                ->groupBy(TrackingVisit::SOURCE)
                ->orderByDesc('count')
                ->get();
        });
    }

    /**
     * Group visit counts by device type.
     */
    public function getVisitsByDevice(): Collection
    {
        return Cache::remember('visits_by_device', now()->addMinutes(10), function () {
            return $this->query()
                ->select(TrackingVisit::DEVICE_TYPE, DB::raw('COUNT(*) as count'))
                ->groupBy(TrackingVisit::DEVICE_TYPE)
                ->orderByDesc('count')
                ->get();
        });
    }

    /**
     * Count visits within the last 7 days.
     */
    public function getVisitsLastWeek(): int
    {
        return Cache::remember('visits_last_week', now()->addMinutes(10), function () {
            return $this->query()
                ->where(TrackingVisit::CREATED_AT, '>=', Carbon::now()->subDays(7))
                ->count();
        });
    }

    /**
     * Get top 10 referers by count.
     */
    public function getTopReferrers(): Collection
    {
        return Cache::remember('top_referrers', now()->addMinutes(10), function () {
            return $this->query()
                ->select(TrackingVisit::REFERER, DB::raw('COUNT(*) as count'))
                ->whereNotNull(TrackingVisit::REFERER)
                ->groupBy(TrackingVisit::REFERER)
                ->orderByDesc('count')
                ->limit(10)
                ->get();
        });
    }

    /**
     * Checks if an IP address has already been recorded for the current day.
     *
     * @param string $ip
     * @return bool
     */
    public function isUniqueForIpToday(string $ip): bool
    {
        return !TrackingVisit::query()
            ->where(TrackingVisit::IP_ADDRESS, $ip)
            ->whereDate(TrackingVisit::VISITED_AT, now()->toDateString())
            ->exists();
    }
}
