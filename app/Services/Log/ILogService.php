<?php

namespace App\Services\Log;

use App\Services\IBaseService;

interface ILogService extends IBaseService
{
    public function clearLogFile(string $logFile): bool;
}
