<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSettingsRequest;
use App\Presenters\Settings\SettingsPresenter;
use App\Repositories\Settings\SettingRepository;
use App\Services\Settings\SettingsService;
use App\Support\Constants\RouteNames\Admin\RouteNamesAdmin;
use App\Support\Constants\ViewNames\Admin\ViewNamesAdmin;
use App\ViewModels\Settings\SettingsViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Class AdminSettingsController
 *
 * Handles the management of application settings within the admin panel.
 *
 * @package App\Http\Controllers\Admin
 */
class AdminSettingsController extends Controller
{

    /**
     * Constructor.
     *
     * @param SettingsService $settingService
     * @param SettingRepository $settingRepository
     */
    public function __construct(
        protected SettingsService $settingService,
        protected SettingRepository $settingRepository
    ) {}

    /**
     * Display a listing of the settings.
     *
     * @return View
     */
    public function index(): View
    {
        $settings = $this->settingRepository->all();

        $viewModel = new SettingsViewModel($settings);
        $presenter = new SettingsPresenter($viewModel);

        return $this->viewWithPresenter(ViewNamesAdmin::SETTINGS, $presenter);
    }

    /**
     * Update the specified settings in storage.
     *
     * @param UpdateSettingsRequest $request
     * @return RedirectResponse
     */
    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $this->settingRepository->bulkUpsert($request->validated());

        return redirect()->route(RouteNamesAdmin::SETTINGS)->with('success', 'Settings updated successfully!');
    }
}
