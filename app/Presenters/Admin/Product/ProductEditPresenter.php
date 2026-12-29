<?php

namespace App\Presenters\Admin\Product;

use App\Models\Product\Product;
use App\Presenters\BasePresenter;
use App\ViewModels\Admin\Product\ProductEditViewModel;

/**
 * Class ProductEditPresenter
 *
 * Presenter for editing a product in the admin panel.
 * Provides convenient access to product attributes for the view layer.
 */
class ProductEditPresenter extends BasePresenter implements IProductEditPresenter
{
    /**
     * ProductEditPresenter constructor.
     *
     * @param ProductEditViewModel $viewModel The view model containing product data.
     */
    public function __construct(ProductEditViewModel $viewModel)
    {
        parent::__construct($viewModel);
    }

    /**
     * Get the product being edited.
     *
     * @return Product The product model.
     */
    public function product(): Product
    {
        return $this->viewModel->getProduct();
    }

    /**
     * Get the name of the product.
     *
     * @return string Product name.
     */
    public function name(): string
    {
        return $this->product()->name;
    }

    /**
     * Get the status badge class based on active status.
     *
     * @return string Bootstrap badge class name.
     */
    public function statusBadge(): string
    {
        return $this->product()->is_active ? 'success' : 'secondary';
    }
}
