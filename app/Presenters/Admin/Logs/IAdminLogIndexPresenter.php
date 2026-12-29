<?php

namespace App\Presenters\Admin\Logs;

use App\Presenters\IBasePresenter;

/**
 * Interface IAdminLogIndexPresenter
 *
 * Contract for presenting data on the admin log index page.
 */
interface IAdminLogIndexPresenter extends IBasePresenter
{
    /**
     * Get parsed log entries.
     *
     * @return array<array<string, mixed>> List of log entries
     */
    public function logs(): array;

    /**
     * Get list of available log files.
     *
     * @return array<int, string> Array of log file names
     */
    public function logFiles(): array;

    /**
     * Get the currently selected log file name.
     *
     * @return string|null Selected file name or null if none
     */
    public function selectedLogFile(): ?string;
}
