<?php

namespace App\ViewModels\Settings;

use Illuminate\Support\Collection;

interface ISettingsViewModel
{
    /**
     * Return all settings as collection.
     *
     * @return Collection
     */
    public function getSettings(): Collection;
}
