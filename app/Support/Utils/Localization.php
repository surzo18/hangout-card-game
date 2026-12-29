<?php

namespace App\Support\Utils;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;

/**
 * Class LocalizationHelper
 *
 * Handles locale selection based on cookies, IP address (GeoIP2), and default configurations.
 */
class Localization
{
    /**
     * Sets the application locale based on the following priority:
     * 1. Locale stored in a cookie
     * 2. GeoIP lookup based on the user's IP address
     * 3. Default locale from configuration
     *
     * @return void
     */
    public static function setLocale(): void
    {
        $defaultLanguage = config('localization.default_language', 'en');
        $availableLocales = array_keys(config('localization.available_languages', ['en']));

        $cookieLocale = Cookie::get('locale');
        if ($cookieLocale && in_array($cookieLocale, $availableLocales, true)) {
            App::setLocale($cookieLocale);
            return;
        }

        App::setLocale($defaultLanguage);

        Cookie::queue('locale', $defaultLanguage, 60 * 24 * 30);
    }

    /**
     * Maps a given country code to a supported language locale.
     *
     * @param string $countryCode The ISO country code (e.g., 'SK', 'CZ', 'US').
     * @return string The mapped language locale (e.g., 'sk', 'en').
     */
    protected static function mapCountryCodeToLanguage(string $countryCode): string
    {
        $map = config('localization.country_to_language');

        return $map[$countryCode] ?? config('localization.default_language');
    }

    /**
     * Retrieves the correct flag icon URL based on the current locale.
     *
     * @return string URL path to the corresponding flag image.
     */
    public static function getFlagIcon(): string
    {
        return match (App::getLocale()) {
            'sk' => asset('assets/imgs/flags/slovakia.png'),
            'cz' => asset('assets/imgs/flags/czech.png'),
            default => asset('assets/imgs/flags/english.png'),
        };
    }
}
