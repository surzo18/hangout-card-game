<?php

namespace App\Presenters\Settings;

use App\Presenters\IBasePresenter;

interface ISettingsPresenter extends IBasePresenter
{
    /**
     * Prepare an array of data to be passed to the view.
     *
     * @return array<string, mixed> An associative array containing settings data.
     */
    public function viewData(): array;
}
