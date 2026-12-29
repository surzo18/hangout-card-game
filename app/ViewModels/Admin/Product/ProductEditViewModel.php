<?php

namespace App\ViewModels\Admin\Product;

use App\Models\Product\Product;
use App\ViewModels\BaseViewModel;

/**
 * ViewModel for editing a product.
 */
class ProductEditViewModel extends BaseViewModel implements IProductEditViewModel
{
    public function __construct(public readonly Product $product) {}

    public function getProduct(): Product
    {
        return $this->product;
    }
}
