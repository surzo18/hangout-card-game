<?php

namespace App\Services\DeviceDetectorService;

use App\Services\BaseService;
use App\Support\Enums\DeviceTypeEnum;

/**
 * Class DeviceDetectorService
 *
 * Service to detect the device type based on the User-Agent string.
 */
class DeviceDetectorService extends BaseService implements IDeviceDetectorService
{
    /**
     * Detects the device type from a given User-Agent string.
     *
     * @param string $userAgent The User-Agent HTTP header string
     * @return string The detected device type (value of DeviceTypeEnum)
     */
    public function detectDeviceType(string $userAgent): string
    {
        $userAgent = strtolower($userAgent);

        if ($this->isEmbedded($userAgent)) {
            return DeviceTypeEnum::EMBEDDED->value;
        }

        if ($this->isBot($userAgent)) {
            return DeviceTypeEnum::BOT->value;
        }

        if ($this->isTablet($userAgent)) {
            return DeviceTypeEnum::TABLET->value;
        }

        if ($this->isMobile($userAgent)) {
            return DeviceTypeEnum::MOBILE->value;
        }

        if ($this->isDesktop($userAgent)) {
            return DeviceTypeEnum::DESKTOP->value;
        }

        return DeviceTypeEnum::OTHER->value;
    }

    /**
     * Determines if the request is coming from an embedded browser (in-app).
     *
     * @param string $ua The User-Agent string
     * @return bool
     */
    private function isEmbedded(string $ua): bool
    {
        return preg_match('/facebookexternalhit|instagram|whatsapp|fbav/', $ua);
    }

    /**
     * Determines if the request is made by a bot or crawler.
     *
     * @param string $ua The User-Agent string
     * @return bool
     */
    private function isBot(string $ua): bool
    {
        return preg_match('/bot|crawl|slurp|spider|mediapartners|google|bing|yandex|baidu|duckduckgo|facebot|ia_archiver/', $ua);
    }

    /**
     * Determines if the request is from a mobile device.
     *
     * @param string $ua The User-Agent string
     * @return bool
     */
    private function isMobile(string $ua): bool
    {
        return preg_match('/mobile|android|iphone|ipod|blackberry|opera mini|opera mobi|iemobile/', $ua);
    }

    /**
     * Determines if the request is from a tablet device.
     *
     * @param string $ua The User-Agent string
     * @return bool
     */
    private function isTablet(string $ua): bool
    {
        return preg_match('/tablet|ipad|playbook|silk/', $ua);
    }

    /**
     * Determines if the request is from a desktop device.
     *
     * @param string $ua The User-Agent string
     * @return bool
     */
    private function isDesktop(string $ua): bool
    {
        return preg_match('/windows|macintosh|linux|ubuntu|desktop|cros|x11|intel|wow64|x86_64/', $ua);
    }
}
