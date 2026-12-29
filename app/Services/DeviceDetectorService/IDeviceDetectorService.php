<?php

namespace App\Services\DeviceDetectorService;

use App\Services\IBaseService;

interface IDeviceDetectorService extends IBaseService
{
    /**
     * Detect device type from a given User-Agent string.
     *
     * @param string $userAgent
     * @return string
     */
    public function detectDeviceType(string $userAgent): string;
}
