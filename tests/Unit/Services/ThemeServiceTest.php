<?php

namespace Tests\Unit\Services;

use App\Services\Theme\ThemeService;
use App\Support\Enums\ThemeEnum;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

/**
 * Class ThemeServiceTest
 *
 * Unit tests for the ThemeService class which handles getting and setting
 * the current UI theme using session storage.
 */
class ThemeServiceTest extends TestCase
{
    /**
     * It should return the default theme when session has no theme set.
     *
     * @return void
     */
    public function test_returns_default_theme_when_session_is_empty(): void
    {
        Session::flush(); // Ensure session is empty

        $service = new ThemeService();

        $this->assertEquals(ThemeEnum::DEFAULT, $service->getCurrentTheme());
    }

    /**
     * It should return the correct theme from session when it is already set.
     *
     * @return void
     */
    public function test_returns_theme_from_session_if_set(): void
    {
        Session::put('theme', ThemeEnum::DARK->value);

        $service = new ThemeService();

        $this->assertEquals(ThemeEnum::DARK, $service->getCurrentTheme());
    }

    /**
     * It should store the selected theme in the session correctly.
     *
     * @return void
     */
    public function test_sets_theme_to_session(): void
    {
        $service = new ThemeService();

        $service->setTheme(ThemeEnum::LIGHT);

        $this->assertEquals(ThemeEnum::LIGHT->value, session('theme'));
    }
}
