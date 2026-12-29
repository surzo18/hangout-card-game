<?php

namespace Tests\Unit\Services;

use App\Models\TrackingVisit\TrackingVisit;
use App\Repositories\TrackingVisit\ITrackingVisitRepository;
use App\Services\DeviceDetectorService\IDeviceDetectorService;
use App\Services\TrackingVisitService\ITrackingVisitService;
use App\Services\TrackingVisitService\TrackingVisitService;
use App\Support\Enums\DeviceTypeEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Mockery;
use ReflectionException;
use Tests\TestCase;

/**
 * Class TrackingVisitServiceTest
 *
 * @covers \App\Services\TrackingVisitService\ITrackingVisitService
 */
class TrackingVisitServiceTest extends TestCase
{
    private IDeviceDetectorService $deviceDetector;
    private ITrackingVisitRepository $visitRepository;
    private ITrackingVisitService $service;

    /**
     * Setup test dependencies.
     */
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();

        $this->deviceDetector = Mockery::mock(IDeviceDetectorService::class);
        $this->visitRepository = Mockery::mock(ITrackingVisitRepository::class);
        $this->service = new TrackingVisitService($this->deviceDetector, $this->visitRepository);
    }

    /**
     * @test
     * It returns false when IP is too frequent in cache.
     */
    public function it_does_not_log_when_request_is_too_frequent(): void
    {
        Cache::put('visit_frequency_127.0.0.1', true, 180);

        $result = $this->service->logVisit([TrackingVisit::IP_ADDRESS => '127.0.0.1']);

        $this->assertFalse($result);
    }

    /**
     * @test
     * It prepares data from request correctly.
     */
    public function it_prepares_data_correctly(): void
    {
        $request = Request::create('/?source=utm_test', 'GET', [], [], [], [
            'HTTP_USER_AGENT' => 'Mozilla/5.0 (Windows NT 10.0)',
            'REMOTE_ADDR' => '127.0.0.1',
        ]);

        $request->headers->set('referer', 'https://facebook.com/somepage');
        $request->setLaravelSession(app('session')->driver());

        $this->deviceDetector
            ->shouldReceive('detectDeviceType')
            ->andReturn(DeviceTypeEnum::DESKTOP->value);

        $data = $this->service->prepareTrackingData($request);

        $this->assertEquals('utm_test', $data[TrackingVisit::SOURCE]);
        $this->assertEquals(DeviceTypeEnum::DESKTOP->value, $data[TrackingVisit::DEVICE_TYPE]);
    }

    /**
     * @test
     * It returns empty array when a bot is detected.
     */
    public function it_skips_logging_bots(): void
    {
        $request = Request::create('/', 'GET');
        $request->headers->set('user-agent', 'Googlebot');

        $this->deviceDetector
            ->shouldReceive('detectDeviceType')
            ->andReturn(DeviceTypeEnum::BOT->value);

        $result = $this->service->prepareTrackingData($request);

        $this->assertEmpty($result);
    }

    /**
     * @test
     * It strips HTML and limits string during sanitization.
     */
    public function it_sanitizes_input(): void
    {
        try {
            $method = new \ReflectionMethod($this->service, 'sanitize');
            $method->setAccessible(true);

            $value = '<script>alert("x")</script> some long string';
            $sanitized = $method->invoke($this->service, $value, 10);

            $this->assertEquals('alert("x")...', $sanitized);
        } catch (ReflectionException $e) {
            $this->fail('Sanitize method not found or not accessible.');
        }
    }
}
