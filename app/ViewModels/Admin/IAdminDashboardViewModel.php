<?php

namespace App\ViewModels\Admin;

use App\ViewModels\IBaseViewModel;

/**
 * Interface IAdminDashboardViewModel
 *
 * Describes the data available for the admin dashboard view.
 */
interface IAdminDashboardViewModel extends IBaseViewModel
{
    public function totalVisits(): int;

    /**
     * @return array<string, int>
     */
    public function visitsBySource(): array;

    public function uniqueVisits(): int;

    /**
     * @return array<string, int>
     */
    public function visitsByDevice(): array;

    /**
     * @return int
     */
    public function visitsLastWeek(): int;

    /**
     * @return array<string, int>
     */
    public function topReferrers(): array;
}
