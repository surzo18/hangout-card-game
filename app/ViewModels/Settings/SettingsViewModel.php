<?php

namespace App\ViewModels\Settings;

use App\Models\Setting\Setting;
use App\ViewModels\BaseViewModel;
use Illuminate\Support\Collection;

/**
 * Class SettingsViewModel
 *
 * @property-read Collection<int, Setting> $settings
 */
class SettingsViewModel extends BaseViewModel implements ISettingsViewModel
{
    public function __construct(
        protected readonly Collection $settings,
    ) {}

    /**
     * @return Collection<int, Setting>
     */
    public function getSettings(): Collection
    {
        return $this->settings;
    }
}
