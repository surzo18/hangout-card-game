<?php

namespace App\Repositories\Product;

use App\Models\Product\Product;
use App\Repositories\WriteableModelRepository;
use Illuminate\Support\Collection;

/**
 * Class ProductRepository
 *
 * Handles product-specific data operations.
 *
 * @extends WriteableModelRepository<Product>
 */
class ProductRepository extends WriteableModelRepository implements IProductRepository
{
    /**
     * @param Product $model
     */
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    /**
     * Find a product by its SKU.
     *
     * @param string $sku The Stock Keeping Unit identifier.
     * @return Product|null The found product or null if not found.
     */
    public function findBySKU(string $sku): ?Product
    {
        return $this->findBy(Product::SKU, $sku);
    }

    /**
     * Get featured products.
     *
     * @param int $limit Number of featured products to retrieve.
     * @return Collection<int, Product> A collection of featured products.
     */
    public function getFeatured(int $limit = 1): Collection
    {
        return $this->query()->where(PRODUCT::IS_FEATURED, true)->limit($limit)->get();
    }
}
