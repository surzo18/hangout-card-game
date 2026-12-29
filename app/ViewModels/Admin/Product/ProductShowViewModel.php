<?php

namespace App\ViewModels\Admin\Product;

use App\Models\Product\Product;
use App\ViewModels\BaseViewModel;

/**
 * Class ProductShowViewModel
 *
 * ViewModel for the product detail view in admin.
 */
class ProductShowViewModel extends BaseViewModel implements IProductShowViewModel
{
    /**
     * ProductShowViewModel constructor.
     *
     * @param Product $product
     */
    public function __construct(public readonly Product $product) {}

    /**
     * Get the product instance.
     *
     * @return Product
     */
    public function getProduct(): Product
    {
        return $this->product;
    }
}
