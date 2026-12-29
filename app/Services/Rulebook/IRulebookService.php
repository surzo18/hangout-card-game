<?php

namespace App\Services\Rulebook;

use App\Services\IBaseService;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Interface IRulebookService
 *
 * Defines contract for retrieving the localized rulebook file response.
 */
interface IRulebookService extends IBaseService
{
    /**
     * Get the response for the rulebook PDF based on the current locale.
     *
     * @return BinaryFileResponse
     *
     * @throws NotFoundHttpException If the rulebook file is not found.
     */
    public function getRulebookResponse(): BinaryFileResponse;
}
