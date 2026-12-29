<?php

namespace App\Services\Rulebook;

use App\Services\BaseService;
use App\Support\Filesystem\Rulebook\IRulebookFileLocator;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class RulebookService extends BaseService implements IRulebookService
{
    /** @var IRulebookFileLocator  */
    private IRulebookFileLocator $fileLocator;

    /**
     * Constructor.
     *
     * @param IRulebookFileLocator $fileLocator
     */
    public function __construct(IRulebookFileLocator $fileLocator)
    {
        $this->fileLocator = $fileLocator;
    }

    /**
     * Get the response for the rulebook PDF based on the current locale.
     *
     * @return BinaryFileResponse
     * @throws NotFoundHttpException
     */
    public function getRulebookResponse(): BinaryFileResponse
    {
        $filePath = $this->fileLocator->locate();

        return response()->file($filePath, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"',
            'Cache-Control'       => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma'              => 'no-cache',
            'Expires'             => 'Sat, 01 Jan 2000 00:00:00 GMT',
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options'        => 'SAMEORIGIN',
        ]);
    }
}
