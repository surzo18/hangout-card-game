<?php

use App\Support\Utils\Localization;

if (!function_exists('getFlagIcon')) {
    /**
     * Retrieves the flag icon based on the current localization settings.
     *
     * @return string The HTML or Unicode representation of the flag icon.
     */
    function getFlagIcon(): string
    {
        return Localization::getFlagIcon();
    }
}
