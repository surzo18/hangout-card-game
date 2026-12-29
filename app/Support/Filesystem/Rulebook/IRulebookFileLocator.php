<?php

namespace App\Support\Filesystem\Rulebook;

use App\Support\Filesystem\IBaseFileLocator;

interface IRulebookFileLocator extends IBaseFileLocator
{
    /**
     * Locate a rulebook file by locale (or fallback).
     *
     * @param string|null $locale
     * @return string Full absolute path to rulebook PDF
     */
    public function locate(?string $locale = null): string;
}
