<?php

namespace Tests\Unit\Support\Utils;

use App\Support\Utils\Localization;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use ReflectionClass;
use ReflectionException;
use Tests\TestCase;

/**
 * Class LocalizationHelperTest
 *
 * Unit tests for the LocalizationHelper class, verifying correct behavior
 * for flag icon retrieval and country-to-locale mapping.
 *
 * @covers \App\Support\Utils\Localization
 */
class LocalizationHelperTest extends TestCase
{
    /**
     * Test that the correct flag image path is returned
     * based on the current application locale.
     *
     * @return void
     */
    public function test_get_flag_icon_returns_correct_path(): void
    {
        App::setLocale('sk');
        $this->assertStringContainsString('slovakia.png', Localization::getFlagIcon());

        App::setLocale('cz');
        $this->assertStringContainsString('czech.png', Localization::getFlagIcon());

        App::setLocale('en');
        $this->assertStringContainsString('english.png', Localization::getFlagIcon());
    }

    /**
     * Test that a country code is correctly mapped to a supported language.
     *
     * This test uses reflection to access the protected method mapCountryCodeToLanguage.
     *
     * @return void
     * @throws ReflectionException
     */
    public function test_map_country_code_to_language(): void
    {
        Config::set('localization.country_to_language', [
            'SK' => 'sk',
            'CZ' => 'cz',
        ]);
        Config::set('localization.default_language', 'en');

        $reflection = new ReflectionClass(Localization::class);
        $method = $reflection->getMethod('mapCountryCodeToLanguage');

        $this->assertEquals('sk', $method->invoke(null, 'SK'));
        $this->assertEquals('cz', $method->invoke(null, 'CZ'));
        $this->assertEquals('en', $method->invoke(null, 'US'));
    }
}
