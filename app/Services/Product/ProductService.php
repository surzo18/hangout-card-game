<?php

namespace App\Services\Product;

use App\Models\Product\Product;
use App\Repositories\Product\IProductRepository;
use App\Services\BaseService;
use App\ViewModels\Product\ProductViewModel;

/**
 * Class ProductService
 *
 * Provides business logic for managing products.
 */
final class ProductService extends BaseService implements IProductService
{
    /**
     * ProductService constructor.
     *
     * @param IProductRepository $productRepository The repository responsible for data access operations.
     */
    public function __construct(
        private readonly IProductRepository $productRepository
    ) {}

    /**
     * Create a new product.
     *
     * @param array<string, mixed> $data Validated product data.
     * @return Product The newly created product.
     */
    public function create(array $data): Product
    {
        return $this->productRepository->create($data);
    }

    /**
     * Update an existing product.
     *
     * @param string $id The ID of the product to update.
     * @param array<string, mixed> $data Validated product data.
     * @return void
     */
    public function update(string $id, array $data): void
    {
        $product = $this->productRepository->find($id);
        $this->productRepository->update($product, $data);
    }

    /**
     * Delete a product.
     *
     * @param string $id The ID of the product to delete.
     * @return void
     */
    public function delete(string $id): void
    {
        $product = $this->productRepository->find($id);
        $this->productRepository->delete($product);
    }
}
