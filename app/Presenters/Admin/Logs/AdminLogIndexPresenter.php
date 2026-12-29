<?php

namespace App\Presenters\Admin\Logs;

use App\Presenters\BasePresenter;
use App\ViewModels\Admin\Logs\IAdminLogIndexViewModel;

/**
 * Presenter for the admin log index page.
 *
 * Provides access to logs, log files and selected log file for the view.
 */
class AdminLogIndexPresenter extends BasePresenter implements IAdminLogIndexPresenter
{
    /**
     * @param IAdminLogIndexViewModel $viewModel View model containing log data
     */
    public function __construct(IAdminLogIndexViewModel $viewModel)
    {
        parent::__construct($viewModel);
    }

    /**
     * Get parsed log entries.
     *
     * @return array<array<string, mixed>> List of log entries
     */
    public function logs(): array
    {
        return $this->viewModel->getLogs();
    }

    /**
     * Get list of available log files.
     *
     * @return array<int, string> Array of log file names
     */
    public function logFiles(): array
    {
        return $this->viewModel->getAvailableLogFiles();
    }

    /**
     * Get the currently selected log file name.
     *
     * @return string|null Selected file name or null if none
     */
    public function selectedLogFile(): ?string
    {
        return $this->viewModel->getSelectedFile();
    }
}
