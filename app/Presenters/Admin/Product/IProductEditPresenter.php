<?php

namespace App\Presenters\Admin\Product;

use App\Models\Product\Product;
use App\Presenters\IBasePresenter;

/**
 * Interface IProductEditPresenter
 *
 * Defines contract for presenting data when editing a product in the admin panel.
 */
interface IProductEditPresenter extends IBasePresenter
{
    /**
     * Get the product being edited.
     *
     * @return Product
     */
    public function product(): Product;

    /**
     * Get the name of the product.
     *
     * @return string
     */
    public function name(): string;

    /**
     * Get the status badge class (e.g. 'success', 'secondary') based on product state.
     *
     * @return string
     */
    public function statusBadge(): string;
}
