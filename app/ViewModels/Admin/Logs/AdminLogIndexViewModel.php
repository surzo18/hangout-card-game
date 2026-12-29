<?php

namespace App\ViewModels\Admin\Logs;

use App\Services\Log\ILogService;
use App\ViewModels\BaseViewModel;

/**
 * @extends BaseViewModel<array>
 */
class AdminLogIndexViewModel extends BaseViewModel implements IAdminLogIndexViewModel
{
    public function __construct(
        protected ?string $selectedLogFile,
        protected array $availableLogFiles,
    ) {}

    public function getSelectedFile(): ?string
    {
        return $this->selectedLogFile;
    }

    public function getAvailableLogFiles(): array
    {
        return $this->availableLogFiles;
    }

    public function getLogs(): array
    {
        if ($this->selectedLogFile && in_array($this->selectedLogFile, $this->availableLogFiles, true)) {
            return app(ILogService::class)->getLogs($this->selectedLogFile);
        }

        return [];
    }
}
