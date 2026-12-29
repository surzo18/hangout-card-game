<?php

namespace App\Support\Filesystem;

use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

abstract class BaseFileLocator implements IBaseFileLocator
{
    public function __construct(
        protected readonly string $basePath
    )
    {
    }

    /**
     * Try to locate a file from prioritized candidates.
     */
    protected function locateFile(array $fileNames, ?callable $onFallback = null): string
    {
        foreach ($fileNames as $index => $file) {
            $path = public_path("{$this->basePath}/{$file}");
            if (file_exists($path)) {
                if ($index > 0 && $onFallback) {
                    $onFallback($file, $index);
                }
                return $path;
            }
        }

        throw new NotFoundHttpException('File not found in any known location');
    }
}
