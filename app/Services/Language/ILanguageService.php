<?php

namespace App\Services\Language;

interface ILanguageService
{
    /**
     * Check if the given language is supported.
     *
     * @param string $lang
     * @return bool
     */
    public function isSupported(string $lang): bool;

    /**
     * Return all supported language codes.
     *
     * @return string[]
     */
    public function getAvailableLanguages(): array;

    /**
     * Get the default language code.
     *
     * @return string
     */
    public function getDefault(): string;

    /**
     * Resolve language code by country code.
     *
     * @param string $country ISO alpha-2 country code (e.g., "SK", "US").
     * @return string|null
     */
    public function getByCountry(string $country): ?string;
}
