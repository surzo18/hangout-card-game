<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Presenters\Admin\AdminDashboardPresenter;
use App\Services\Admin\AdminDashboardService;
use App\Support\Constants\ViewNames\Admin\ViewNamesAdmin;
use App\ViewModels\Admin\AdminDashboardViewModel;
use Illuminate\View\View;

/**
 * Class AdminDashboardController
 *
 * Handles the display of the admin dashboard, providing an overview of key analytics data.
 * This controller retrieves and passes data to the dashboard view for visualization.
 */
class AdminDashboardController extends Controller
{
    /**
     * @param AdminDashboardService $dashboardService
     */
    public function __construct(protected readonly AdminDashboardService $dashboardService) {}

    /**
     * Show the admin dashboard with analytics data.
     *
     * @return View
     */
    public function show(): View
    {
        $dashboardData = $this->dashboardService->getDashboardData();

        $viewModel = new AdminDashboardViewModel($dashboardData);
        $presenter = new AdminDashboardPresenter($viewModel);

        return $this->viewWithPresenter(ViewNamesAdmin::DASHBOARD, $presenter);
    }
}
