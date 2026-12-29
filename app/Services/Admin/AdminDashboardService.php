<?php

namespace App\Services\Admin;

use App\Repositories\TrackingVisit\ITrackingVisitRepository;
use App\Services\BaseService;

class AdminDashboardService extends BaseService implements IAdminDashboardService
{
    /**
     * @param ITrackingVisitRepository $trackingVisitRepository
     */
    public function __construct(protected readonly ITrackingVisitRepository $trackingVisitRepository) {}

    /**
     * Get all necessary data for the admin dashboard.
     *
     * @return array
     */
    public function getDashboardData(): array
    {
        return [
            'totalVisits' => $this->trackingVisitRepository->getTotalVisits(),
            'visitsBySource' => $this->trackingVisitRepository->getVisitsBySource(),
            'uniqueVisits' => $this->trackingVisitRepository->getUniqueVisits(),
            'visitsByDevice' => $this->trackingVisitRepository->getVisitsByDevice(),
            'visitsLastWeek' => $this->trackingVisitRepository->getVisitsLastWeek(),
            'topReferrers' => $this->trackingVisitRepository->getTopReferrers(),
            'convertedVisits' => 0, // Todo:
        ];
    }
}
