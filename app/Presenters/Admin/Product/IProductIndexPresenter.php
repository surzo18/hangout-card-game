<?php

namespace App\Presenters\Admin\Product;

use App\Models\Product\Product;
use App\Presenters\IBasePresenter;

/**
 * Interface IProductIndexPresenter
 *
 * Defines the contract for presenting product data in a list (index) view for the admin panel.
 */
interface IProductIndexPresenter extends IBasePresenter
{
    /**
     * Get the product instance.
     *
     * @return Product The product being presented.
     */
    public function product(): Product;

    /**
     * Get the product name.
     *
     * @return string Name of the product.
     */
    public function name(): string;

    /**
     * Get the formatted price.
     *
     * @return string Price string with currency (e.g. "9.90 €").
     */
    public function price(): string;

    /**
     * Check if the product is active.
     *
     * @return bool True if active, false otherwise.
     */
    public function isActive(): bool;

    /**
     * Get the HTML badge representing the status.
     *
     * @return string HTML string for the status badge.
     */
    public function statusBadge(): string;

    /**
     * Get a human-readable label for product visibility.
     *
     * @return string Visibility label (e.g. "Visible", "Hidden").
     */
    public function visibilityLabel(): string;
}
