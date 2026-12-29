<?php

namespace App\Services\Admin;

use App\Services\IBaseService;

interface IAdminDashboardService extends IBaseService
{
    public function getDashboardData(): array;
}
