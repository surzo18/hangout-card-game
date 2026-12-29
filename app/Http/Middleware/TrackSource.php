<?php

namespace App\Http\Middleware;

use App\Models\TrackingVisit\TrackingVisit;
use App\Repositories\TrackingVisit\ITrackingVisitRepository;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

readonly class TrackSource
{
    public function __construct(
        private ITrackingVisitRepository $trackingService
    ) {}

    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure(Request): mixed $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return $next($request);
        }

        try {
            // Todo: Fix and test this
            $data = $this->trackingService->prepareTrackingData($request);

            if (!empty($data)) {
                $this->trackingService->logVisit([
                    TrackingVisit::SOURCE       => $data[TrackingVisit::SOURCE] ?? null,
                    TrackingVisit::IP_ADDRESS   => $data[TrackingVisit::IP_ADDRESS] ?? null,
                    TrackingVisit::USER_AGENT   => $data[TrackingVisit::USER_AGENT] ?? null,
                    TrackingVisit::REFERER      => $data[TrackingVisit::REFERER] ?? null,
                    TrackingVisit::SESSION_ID   => $data[TrackingVisit::SESSION_ID] ?? null,
                    TrackingVisit::COUNTRY      => $data[TrackingVisit::COUNTRY] ?? null,
                    TrackingVisit::CITY         => $data[TrackingVisit::CITY] ?? null,
                    TrackingVisit::DEVICE_TYPE  => $data[TrackingVisit::DEVICE_TYPE] ?? null,
                    TrackingVisit::IS_UNIQUE    => $data[TrackingVisit::IS_UNIQUE] ?? false,
                    TrackingVisit::VISITED_AT   => $data[TrackingVisit::VISITED_AT] ?? now(),
                ]);
            }

        } catch (\Throwable $e) {
            Log::error('Failed to log visit in TrackSource middleware', [
                'error'      => $e->getMessage(),
                'ip_address' => $request->ip(),
                'source'     => $request->query(TrackingVisit::SOURCE),
            ]);
        }

        return $next($request);
    }
}
