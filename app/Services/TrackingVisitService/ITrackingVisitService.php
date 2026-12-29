<?php

namespace App\Services\TrackingVisitService;

use App\Services\IBaseService;
use Illuminate\Http\Request;

interface ITrackingVisitService extends IBaseService
{
    public function logVisit(array $data): bool;

    public function prepareTrackingData(Request $request): array;
}
