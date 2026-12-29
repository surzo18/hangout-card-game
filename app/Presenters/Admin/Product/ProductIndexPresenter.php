<?php

namespace App\Presenters\Admin\Product;

use App\Models\Product\Product;
use App\Presenters\BasePresenter;

/**
 * Class ProductPresenter
 *
 * Prepares presentation logic for product detail.
 */
final class ProductIndexPresenter extends BasePresenter implements IProductIndexPresenter
{
    /**
     * Returns the underlying Product model.
     *
     * @return Product
     */
    public function product(): Product
    {
        return $this->viewModel->product;
    }

    /**
     * Get the product name.
     *
     * @return string
     */
    public function name(): string
    {
        return $this->product()->name;
    }

    /**
     * Determine if the product is active.
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->product()->is_active;
    }

    /**
     * Get the badge color based on product activity status.
     *
     * @return string
     */
    public function statusBadge(): string
    {
        return $this->isActive() ? 'success' : 'secondary';
    }

    /**
     * Get the formatted product price with currency.
     *
     * @return string
     */
    public function price(): string
    {
        return number_format($this->product()->price, 2) . ' €';
    }

    /**
     * Get the formatted discount, if available.
     *
     * @return string|null
     */
    public function discount(): ?string
    {
        return $this->product()->discount > 0
            ? '-' . number_format($this->product()->discount, 2) . ' €'
            : null;
    }

    /**
     * Get the label for visibility (e.g. 'Visible', 'Hidden').
     *
     * @return string
     */
    public function visibilityLabel(): string
    {
        return ucfirst($this->product()->visibility ?? 'hidden');
    }
}
