<?php

namespace App\ViewModels\Admin;

use App\ViewModels\BaseViewModel;

/**
 * Class AdminDashboardViewModel
 *
 * ViewModel for passing admin dashboard data to the view.
 */
class AdminDashboardViewModel extends BaseViewModel implements IAdminDashboardViewModel
{
    /**
     * @param array $data The raw dashboard data.
     */
    public function __construct(
        public readonly array $data
    ) {}

    /**
     * Get total visits.
     *
     * @return int
     */
    public function totalVisits(): int
    {
        return $this->data['totalVisits'] ?? 0;
    }

    /**
     * Get visits by source.
     *
     * @return array<string, int>
     */
    public function visitsBySource(): array
    {
        return $this->data['visitsBySource'] ?? [];
    }

    /**
     * Get number of unique visits.
     *
     * @return int
     */
    public function uniqueVisits(): int
    {
        return $this->data['uniqueVisits'] ?? 0;
    }

    /**
     * Get visits by device type.
     *
     * @return array<string, int>
     */
    public function visitsByDevice(): array
    {
        return $this->data['visitsByDevice'] ?? [];
    }

    /**
     * Get total visits from the last 7 days.
     *
     * @return int
     */
    public function visitsLastWeek(): int
    {
        return $this->data['visitsLastWeek'] ?? 0;
    }

    /**
     * Get top referrer URLs.
     *
     * @return array<string, int>
     */
    public function topReferrers(): array
    {
        return $this->data['topReferrers'] ?? [];
    }

    public function convertedVisits(): int
    {
        return $this->data['convertedVisits'] ?? 0;
    }
}
