<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateShippingRequest;
use App\Presenters\Shipping\ShippingPresenter;
use App\Repositories\Shipping\IShippingRepository;
use App\Services\Shipping\IShippingService;
use App\Support\Constants\RouteNames\Admin\RouteNamesAdmin;
use App\Support\Constants\ViewNames\Admin\ViewNamesAdmin;
use App\Support\Enums\FlashType;
use App\ViewModels\Shipping\ShippingViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Class AdminShippingController
 *
 * Handles editing of shipping options in the admin panel.
 */
class AdminShippingController extends Controller
{
    public function __construct(
        public readonly IShippingService $shippingService,
        public readonly IShippingRepository $shippingRepository,
    ) {}

    /**
     * Show the form for editing the shipping option.
     *
     * @param string $id
     * @return View
     */
    public function edit(string $id): View
    {
        $shipping = $this->shippingRepository->find($id);

        $viewModel = new ShippingViewModel($shipping);
        $presenter = new ShippingPresenter($viewModel);

        return $this->viewWithPresenter(ViewNamesAdmin::SHIPPINGS_UPDATE, $presenter);
    }

    /**
     * Update the specified shipping option.
     *
     * @param UpdateShippingRequest $request
     * @param string $id
     * @return RedirectResponse
     */
    public function update(UpdateShippingRequest $request, string $id): RedirectResponse
    {
        $this->shippingService->update($id, $request->validated());

        return redirect()->route(RouteNamesAdmin::SHIPPINGS)
            ->with(FlashType::SUCCESS->value, __('Shipping option updated.'));
    }

    /**
     * Display a list of shipping methods.
     *
     * @return View
     */
    public function index(): View
    {
        $shipping = $this->shippingRepository->all();

        $viewModel = new ShippingViewModel(null, $shipping);
        $presenter = new ShippingPresenter($viewModel);

        return $this->viewWithPresenter(ViewNamesAdmin::SHIPPINGS, $presenter);
    }
}
