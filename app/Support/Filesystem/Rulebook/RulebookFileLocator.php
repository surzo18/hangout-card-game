<?php

namespace App\Support\Filesystem\Rulebook;

use App\Support\Filesystem\BaseFileLocator;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

/**
 * Class RulebookFileLocator
 *
 * Locates a localized rulebook PDF file for a given locale, with fallback support.
 *
 * This class delegates actual file location logic to the base class, but adds
 * domain-specific filename generation logic for rulebooks (e.g. RULEBOOK_EN.pdf).
 */
class RulebookFileLocator extends BaseFileLocator implements IRulebookFileLocator
{
    private const PREFIX = 'RULEBOOK_';
    private const EXT = '.pdf';

    /**
     * @param string $basePath The directory where rulebooks are located (relative to public/).
     * @param string $defaultFileName The default fallback filename if no locale-specific file exists.
     */
    public function __construct(
        string $basePath,
        private readonly string $defaultFileName
    ) {
        parent::__construct($basePath);
    }

    /**
     * Locate the rulebook file for a specific locale or fallback to the default.
     *
     * Example: for locale 'sk', looks for 'RULEBOOK_SK.pdf' and falls back to the default if not found.
     *
     * @param string|null $locale Optional locale to locate rulebook for. Defaults to App::getLocale().
     * @return string Full path to the rulebook file.
     */
    public function locate(?string $locale = null): string
    {
        $locale = $locale ?? App::getLocale();
        $localizedFile = self::PREFIX . strtoupper($locale) . self::EXT;

        return $this->locateFile(
            [$localizedFile, $this->defaultFileName],
            fn(string $used, int $index) => Log::notice("Rulebook fallback to '{$used}' at position {$index}")
        );
    }
}
