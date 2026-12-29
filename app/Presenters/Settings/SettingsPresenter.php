<?php

namespace App\Presenters\Settings;

use App\Presenters\BasePresenter;
use App\ViewModels\IBaseViewModel;

/**
 * Class SettingsPresenter
 *
 * Prepares view-related data for the settings page.
 */
class SettingsPresenter extends BasePresenter implements ISettingsPresenter
{
    public function __construct(
        protected IBaseViewModel $viewModel
    ) {
        parent::__construct($viewModel);
    }

    /**
     * Prepare an array of data to be passed to the view.
     *
     * @return array<string, mixed> An associative array containing settings data.
     */
    public function viewData(): array
    {
        return [
            'settings' => $this->viewModel->getSettings(),
        ];
    }
}
