<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Presenters\Admin\Logs\AdminLogIndexPresenter;
use App\Services\Log\ILogService;
use App\Services\Log\LogService;
use App\Support\Constants\RouteNames\Admin\RouteNamesAdmin;
use App\Support\Constants\ViewNames\Admin\ViewNamesAdmin;
use App\Support\Enums\FlashType;
use App\ViewModels\Admin\Logs\AdminLogIndexViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Class AdminLogsController
 *
 * Handles displaying and clearing log files in the admin panel.
 * This controller delegates log-related operations to `LogService`.
 *
 * @package App\Http\Controllers\Admin
 */
class AdminLogsController extends Controller
{
    /**
     * Constructor
     *
     * @param ILogService $logService Injected service for handling logs.
     */
    public function __construct(protected readonly ILogService $logService) {}

    /**
     * Display the logs in the admin panel.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        // Todo: add specific request
        $selectedLogFile = $request->query('log_file');

        $logFiles = $this->logService->getLogFiles();

        $viewModel = new AdminLogIndexViewModel($selectedLogFile, $logFiles);
        $presenter = new AdminLogIndexPresenter($viewModel);

        return $this->viewWithPresenter(ViewNamesAdmin::LOGS, $presenter);
    }

    /**
     * Clear a specific log file.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function clear(Request $request): RedirectResponse
    {
        // Todo: add specific request
        $logFile = $request->input('log_file');

        $cleared = $this->logService->clearLogFile($logFile);

        return redirect()
            ->route(RouteNamesAdmin::LOGS)
            ->with(
                $cleared ? FlashType::SUCCESS->value : FlashType::ERROR->value,
                $cleared ? __('Log file cleared successfully.') : __('Log file not found.')
            );
    }
}
