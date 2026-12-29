<?php

namespace App\Presenters\Admin\Product;

use App\Models\Product\Product;
use App\Presenters\IBasePresenter;

/**
 * Interface IProductShowPresenter
 *
 * Defines the contract for presenting detailed product data in the admin panel.
 */
interface IProductShowPresenter extends IBasePresenter
{
    /**
     * Get the product being presented.
     *
     * @return Product The product instance.
     */
    public function product(): Product;

    /**
     * Get the formatted product price.
     *
     * @return string The formatted price (e.g. "12.99 €").
     */
    public function price(): string;

    /**
     * Get the human-readable visibility status.
     *
     * @return string Visibility label (e.g. "Visible", "Hidden", "Draft").
     */
    public function visibility(): string;
}
