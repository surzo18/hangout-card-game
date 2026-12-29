<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Presenters\Admin\Product\ProductCreatePresenter;
use App\Presenters\Admin\Product\ProductEditPresenter;
use App\Presenters\Admin\Product\ProductIndexPresenter;
use App\Presenters\Admin\Product\ProductShowPresenter;
use App\Repositories\Product\IProductRepository;
use App\Services\Product\IProductService;
use App\Services\Product\ProductService;
use App\Support\Constants\RouteNames\Admin\RouteNamesAdmin;
use App\Support\Constants\ViewNames\Admin\ViewNamesAdmin;
use App\Support\Enums\FlashType;
use App\ViewModels\Admin\Product\ProductCreateViewModel;
use App\ViewModels\Admin\Product\ProductEditViewModel;
use App\ViewModels\Admin\Product\ProductIndexViewModel;
use App\ViewModels\Admin\Product\ProductShowViewModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Class AdminProductController
 *
 * Handles product management in the admin panel.
 */
class AdminProductController extends Controller
{
    /**
     * AdminProductController constructor.
     *
     * @param ProductService $productService The service responsible for handling product-related operations.
     */
    public function __construct(
        public readonly IProductService $productService,
        public readonly IProductRepository $productRepository,
    ){}

    /**
     * Display a paginated list of products in the admin panel.
     *
     * @return View The view displaying the product list.
     */
    public function index(): View
    {
        $products = $this->productRepository->getQuery()->latest()->paginate(15);

        $viewModel = new ProductIndexViewModel($products);
        $presenter = new ProductIndexPresenter($viewModel);

        return $this->viewWithPresenter(ViewNamesAdmin::PRODUCTS, $presenter);
    }

    /**
     * Show details for a specific product in the admin panel.
     *
     * @param string $id The ID of the product to display.
     * @return View The view displaying the product details.
     */
    public function show(string $id): View
    {
        $product = $this->productRepository->find($id);

        $viewModel = new ProductShowViewModel($product);
        $presenter = new ProductShowPresenter($viewModel);

        return $this->viewWithPresenter(ViewNamesAdmin::PRODUCTS_SHOW, $presenter);
    }

    /**
     * Show product creation form.
     *
     * @return View
     */
    public function create(): View
    {
        $viewModel = new ProductCreateViewModel();
        $presenter = new ProductCreatePresenter($viewModel);

        return $this->viewWithPresenter(ViewNamesAdmin::PRODUCTS_CREATE, $presenter);
    }

    /**
     * Store a newly created product in the system.
     *
     * @param ProductRequest $request
     * @return RedirectResponse
     */
    public function store(ProductRequest $request): RedirectResponse
    {
        $product = $this->productService->create($request->validated());

        return redirect()
            ->route(RouteNamesAdmin::PRODUCTS_SHOW, $product->id)
            ->with('success', trans('Product created successfully.'));
    }

    /**
     * Show the form for editing an existing product.
     *
     * @param string $id The product ID.
     * @return View
     */
    public function edit(string $id): View
    {
        $product = $this->productRepository->find($id);

        $viewModel = new ProductEditViewModel($product);
        $presenter = new ProductEditPresenter($viewModel);

        return $this->viewWithPresenter(ViewNamesAdmin::PRODUCTS_SHOW, $presenter);
    }

    /**
     * Update the specified product in the system.
     *
     * @param UpdateProductRequest $request
     * @param string $id The product ID.
     * @return RedirectResponse
     */
    public function update(UpdateProductRequest $request, string $id): RedirectResponse
    {
        $this->productService->update($id, $request->validated());

        return redirect()
            ->route(RouteNamesAdmin::PRODUCTS_SHOW, $id)
            ->with(FlashType::SUCCESS->value, trans('Product updated.'));
    }

    /**
     * Delete the specified product from the system.
     *
     * @param string $id The product ID.
     * @return RedirectResponse
     */
    public function destroy(string $id): RedirectResponse
    {
        $this->productService->delete($id);

        return redirect()
            ->route(RouteNamesAdmin::PRODUCTS)
            ->with('success', trans('Product deleted.'));
    }
}
