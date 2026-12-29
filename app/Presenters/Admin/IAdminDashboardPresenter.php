<?php

namespace App\Presenters\Admin;

use App\Presenters\IBasePresenter;

/**
 * Interface IAdminDashboardPresenter
 *
 * Defines the contract for the admin dashboard presenter.
 */
interface IAdminDashboardPresenter extends IBasePresenter
{
    /**
     * Get the headline text for the dashboard view.
     *
     * @return string Dashboard title string.
     */
    public function headline(): string;

    /**
     * Determine whether there are any recorded visitors.
     *
     * @return bool True if visits are present, false otherwise.
     */
    public function hasVisitors(): bool;

    /**
     * Get calculated conversion rate as formatted percentage string.
     *
     * @return string Conversion rate percentage (e.g., "25.00%").
     */
    public function conversionRate(): string;
}
