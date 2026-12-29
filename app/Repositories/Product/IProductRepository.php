<?php

namespace App\Repositories\Product;

use App\Models\Product\Product;
use App\Repositories\IWriteableModelRepository;
use Illuminate\Support\Collection;

interface IProductRepository extends IWriteableModelRepository
{
    /**
     * Find a product by SKU.
     *
     * @param string $sku
     * @return Product|null
     */
    public function findBySKU(string $sku): ?Product;

    /**
     * Get featured products.
     *
     * @param int $limit
     * @return Collection A collection of featured products.
     */
    public function getFeatured(int $limit = 1): Collection;
}
