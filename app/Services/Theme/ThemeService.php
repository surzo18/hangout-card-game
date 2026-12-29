<?php

namespace App\Services\Theme;

use App\Services\BaseService;
use App\Support\Enums\ThemeEnum;

class ThemeService extends BaseService implements IThemeService
{
    protected const SESSION_KEY = 'theme';

    /**
     * Get the currently active theme from session or default.
     */
    public function getCurrentTheme(): ThemeEnum
    {
        return ThemeEnum::tryFrom(session(self::SESSION_KEY, ThemeEnum::DEFAULT->value)) ?? ThemeEnum::DEFAULT;
    }

    /**
     * Set the desired theme into session.
     */
    public function setTheme(ThemeEnum $theme): void
    {
        session()->put(self::SESSION_KEY, $theme->value);
    }
}
