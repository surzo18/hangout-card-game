<?php

namespace App\Services\TrackingVisitService;

use App\Models\TrackingVisit\TrackingVisit;
use App\Repositories\TrackingVisit\ITrackingVisitRepository;
use App\Services\BaseService;
use App\Services\DeviceDetectorService\IDeviceDetectorService;
use App\Support\Enums\DeviceTypeEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Class TrackingVisitService
 *
 * Logs and prepares data for visitor tracking.
 */
class TrackingVisitService extends BaseService implements ITrackingVisitService
{
    public function __construct(
        protected IDeviceDetectorService $deviceDetector,
        protected ITrackingVisitRepository $visitRepository
    ) {}

    /**
     * Logs a tracking visit if eligible.
     *
     * @param array $data
     * @return bool
     */
    public function logVisit(array $data): bool
    {
        $ip = $data[TrackingVisit::IP_ADDRESS] ?? '';
        if ($this->isTooFrequent($ip)) {
            return false;
        }

        $data[TrackingVisit::IS_UNIQUE] = $this->visitRepository->isUniqueForIpToday($ip);

        try {
            TrackingVisit::create($data);
            return true;
        } catch (\Throwable $e) {
            Log::error('Tracking visit logging failed', [
                'exception' => $e->getMessage(),
                'data' => $data,
            ]);
            return false;
        }
    }

    /**
     * Prepares sanitized tracking data from a request.
     *
     * @param Request $request
     * @return array
     */
    public function prepareTrackingData(Request $request): array
    {
        $source = $this->resolveSource($request);
        $referer = $this->sanitize($request->headers->get(TrackingVisit::REFERER), 255);
        $userAgent = $this->sanitize($request->userAgent(), 1024);
        $deviceType = $this->deviceDetector->detectDeviceType($userAgent);

        if ($deviceType === DeviceTypeEnum::BOT->value) {
            return [];
        }

        return [
            TrackingVisit::SOURCE       => $source,
            TrackingVisit::IP_ADDRESS   => $request->ip(),
            TrackingVisit::USER_AGENT   => $userAgent,
            TrackingVisit::REFERER      => $referer,
            TrackingVisit::SESSION_ID   => $request->session()->getId(),
            TrackingVisit::DEVICE_TYPE  => $deviceType,
            TrackingVisit::VISITED_AT   => now(),
        ];
    }

    /**
     * Resolves source from query or referer header.
     *
     * @param Request $request
     * @return string
     */
    protected function resolveSource(Request $request): string
    {
        $source = $request->query(TrackingVisit::SOURCE);
        if ($source) {
            return $this->sanitize($source, 50);
        }

        $referer = $request->headers->get(TrackingVisit::REFERER);
        return $this->sanitize(match (true) {
            str_contains($referer, 'google.')   => 'Google',
            str_contains($referer, 'facebook.') => 'Facebook',
            str_contains($referer, 'twitter.')  => 'Twitter',
            $referer                             => 'External',
            default                              => 'Direct',
        }, 50);
    }

    /**
     * Checks if the same IP requested too recently.
     *
     * @param string $ip
     * @return bool
     */
    protected function isTooFrequent(string $ip): bool
    {
        if (!$ip) {
            return true;
        }

        $key = "visit_frequency_{$ip}";

        if (Cache::has($key)) {
            return true;
        }

        Cache::put($key, true, now()->addMinutes(3));
        return false;
    }

    /**
     * Trims and strips dangerous characters.
     *
     * @param string|null $value
     * @param int $limit
     * @return string
     */
    protected function sanitize(?string $value, int $limit): string
    {
        return Str::limit(strip_tags((string) $value), $limit);
    }
}
