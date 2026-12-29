<?php

namespace App\Presenters\Admin;

use App\Presenters\BasePresenter;
use App\ViewModels\Admin\AdminDashboardViewModel;

/**
 * Class AdminDashboardPresenter
 *
 * Prepares data for rendering the admin dashboard view.
 * Handles formatting and calculations such as conversion rates and visit status.
 */
class AdminDashboardPresenter extends BasePresenter implements IAdminDashboardPresenter
{
    /**
     * AdminDashboardPresenter constructor.
     *
     * @param AdminDashboardViewModel $viewModel The view model for the admin dashboard.
     */
    public function __construct(AdminDashboardViewModel $viewModel)
    {
        parent::__construct($viewModel);
    }

    /**
     * Get the dashboard headline text.
     *
     * @return string The translated dashboard title.
     */
    public function headline(): string
    {
        return __('Admin Dashboard');
    }

    /**
     * Determine whether there are any visits tracked.
     *
     * @return bool True if there are visits, false otherwise.
     */
    public function hasVisitors(): bool
    {
        return $this->viewModel->totalVisits() > 0;
    }

    /**
     * Get calculated conversion rate as formatted percentage string.
     *
     * @return string Conversion rate percentage (e.g., "24.35%").
     */
    public function conversionRate(): string
    {
        $converted = $this->viewModel->convertedVisits() ?? 0;
        $total = $this->viewModel->totalVisits();

        if ($total === 0) {
            return '0%';
        }

        $rate = round(($converted / $total) * 100, 2);
        return "{$rate}%";
    }
}
