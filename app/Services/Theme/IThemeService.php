<?php

namespace App\Services\Theme;

use App\Support\Enums\ThemeEnum;

/**
 * Interface IThemeService
 *
 * Defines the contract for retrieving and setting the current UI theme.
 */
interface IThemeService
{
    /**
     * Get the currently active theme.
     *
     * Retrieves the user's theme preference from the session or defaults to ThemeEnum::DEFAULT.
     *
     * @return ThemeEnum
     */
    public function getCurrentTheme(): ThemeEnum;

    /**
     * Set the desired theme for the user session.
     *
     * Stores the selected theme in the session so it persists across requests.
     *
     * @param ThemeEnum $theme
     * @return void
     */
    public function setTheme(ThemeEnum $theme): void;
}
