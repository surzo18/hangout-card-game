<?php

namespace Tests\Unit\Services;

use App\Services\DeviceDetectorService\DeviceDetectorService;
use App\Support\Enums\DeviceTypeEnum;
use Tests\TestCase;

/**
 * @covers \App\Services\DeviceDetectorService\DeviceDetectorService
 * @group device-detection
 */
class DeviceDetectorServiceTest extends TestCase
{
    private DeviceDetectorService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new DeviceDetectorService();
    }

    /**
     * @test
     * @dataProvider userAgentProvider
     */
    public function it_detects_device_type_correctly(string $userAgent, DeviceTypeEnum $expected): void
    {
        $result = $this->service->detectDeviceType($userAgent);

        $this->assertEquals($expected->value, $result);
    }

    /**
     * Provides user agent examples with expected device type.
     *
     * @return array[]
     */
    public static function userAgentProvider(): array
    {
        return [
            'Mobile' => ['Mozilla/5.0 (iPhone; CPU iPhone OS 13_5_1) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.1.1 Mobile/15E148 Safari/604.1', DeviceTypeEnum::MOBILE],
            'Tablet' => ['Mozilla/5.0 (iPad; CPU OS 13_4_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.1 Mobile/15E148 Safari/604.1', DeviceTypeEnum::TABLET],
            'Desktop' => ['Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/83.0.4103.116 Safari/537.36', DeviceTypeEnum::DESKTOP],
            'Bot' => ['Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', DeviceTypeEnum::BOT],
            'Embedded (Facebook)' => ['facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)', DeviceTypeEnum::EMBEDDED],
            'Other/Unknown' => ['SomeWeirdBrowser/1.0 (Unknown OS)', DeviceTypeEnum::OTHER],
        ];
    }
}
