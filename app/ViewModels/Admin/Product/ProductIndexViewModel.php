<?php

namespace App\ViewModels\Admin\Product;

use App\Models\Product\Product;
use App\ViewModels\BaseViewModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Class ProductViewModel
 *
 * Represents product-related data for various admin views (index, show, create, edit).
 *
 * @property-read LengthAwarePaginator<Product>|null $products The paginated product list (used in index view).
 */
final class ProductIndexViewModel extends BaseViewModel implements IProductIndexViewModel
{
    /**
     * ProductViewModel constructor.
     *
     * @param LengthAwarePaginator<Product>|null $products Paginated list of products.
     */
    public function __construct(
        public ?LengthAwarePaginator $products = null,
    ) {}

    /**
     * Get the visible columns in index view.
     *
     * @return array<string, string>
     */
    public function getColumns(): array
    {
        return [
            Product::ID        => 'ID',
            Product::NAME      => 'Name',
            Product::PRICE     => 'Price',
            Product::STOCK     => 'Stock',
            Product::IS_ACTIVE => 'Active',
            'actions'           => 'Actions',
        ];
    }
}
