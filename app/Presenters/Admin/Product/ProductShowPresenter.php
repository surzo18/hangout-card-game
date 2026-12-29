<?php

namespace App\Presenters\Admin\Product;

use App\Models\Product\Product;
use App\Presenters\BasePresenter;
use App\ViewModels\Admin\Product\ProductShowViewModel;

class ProductShowPresenter extends BasePresenter implements IProductShowPresenter
{
    /**
     * @param ProductShowViewModel $viewModel
     */
    public function __construct(ProductShowViewModel $viewModel)
    {
        parent::__construct($viewModel);
    }

    /**
     * Get the underlying product.
     *
     * @return Product
     */
    public function product(): Product
    {
        return $this->viewModel->getProduct();
    }

    /**
     * Get formatted price.
     *
     * @return string
     */
    public function price(): string
    {
        return number_format($this->product()->price, 2) . ' €';
    }

    /**
     * Get visibility label.
     *
     * @return string
     */
    public function visibility(): string
    {
        return ucfirst($this->product()->visibility ?? 'hidden');
    }
}
