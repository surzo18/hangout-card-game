<?php

namespace App\Http\Controllers\Rulebook;

use App\Http\Controllers\Controller;
use App\Services\Rulebook\RulebookService;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Class RulebookController
 *
 * Serves the localized PDF rulebook.
 */
final class RulebookController extends Controller
{
    /**
     * @param RulebookService $rulebookService
     */
    public function __construct(
        public readonly RulebookService $rulebookService
    )
    {

    }

    /**
     * Serve the rulebook PDF file based on locale.
     *
     * @return BinaryFileResponse
     */
    public function show(): BinaryFileResponse
    {
        return $this->rulebookService->getRulebookResponse();
    }
}
