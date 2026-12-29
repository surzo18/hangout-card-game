<?php

namespace App\Services\Language;

class LanguageService implements ILanguageService
{
    /**
     * Check if the given language is allowed.
     */
    public function isSupported(string $lang): bool
    {
        return in_array($lang, $this->getAvailableLanguages(), true);
    }

    /**
     * Return all supported language codes.
     */
    public function getAvailableLanguages(): array
    {
        return array_keys(config('localization.available_languages', []));
    }

    /**
     * Get the default language.
     */
    public function getDefault(): string
    {
        return config('localization.default_language', 'en');
    }

    /**
     * Map a country code to a preferred language (used with GeoIP, optional).
     */
    public function getByCountry(string $country): ?string
    {
        return config('localization.country_to_language')[$country] ?? null;
    }
}
