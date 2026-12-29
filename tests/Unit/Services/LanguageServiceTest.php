<?php

namespace Tests\Unit\Services;

use App\Services\Language\LanguageService;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

/**
 * Class LanguageServiceTest
 *
 * Unit tests for the LanguageService which handles language support,
 * defaults, and resolution based on configuration and country codes.
 */
class LanguageServiceTest extends TestCase
{
    /**
     * Test that a supported language is correctly recognized
     * and unsupported language is rejected.
     *
     * @return void
     */
    public function test_it_recognizes_supported_language(): void
    {
        Config::set('localization.available_languages', ['sk' => 'Slovak', 'en' => 'English']);

        $service = new LanguageService();

        $this->assertTrue($service->isSupported('sk'));
        $this->assertFalse($service->isSupported('de'));
    }

    /**
     * Test that the default language is returned as defined in config.
     *
     * @return void
     */
    public function test_it_returns_default_language(): void
    {
        Config::set('localization.default_language', 'sk');

        $service = new LanguageService();

        $this->assertSame('sk', $service->getDefault());
    }

    /**
     * Test that the language is correctly resolved from a country code.
     * Returns null if country code is not mapped.
     *
     * @return void
     */
    public function test_it_resolves_language_by_country(): void
    {
        Config::set('localization.country_to_language', [
            'US' => 'en',
            'SK' => 'sk',
            'DE' => 'de',
        ]);

        $service = new LanguageService();

        $this->assertSame('sk', $service->getByCountry('SK'));
        $this->assertSame('en', $service->getByCountry('US'));
        $this->assertNull($service->getByCountry('XX')); // unknown country
    }

    /**
     * Test that available language codes are returned correctly.
     *
     * @return void
     */
    public function test_it_returns_all_available_languages(): void
    {
        Config::set('localization.available_languages', [
            'en' => 'English',
            'sk' => 'Slovak',
        ]);

        $service = new LanguageService();

        $this->assertEquals(['en', 'sk'], $service->getAvailableLanguages());
    }
}
