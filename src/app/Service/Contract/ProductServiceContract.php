<?php

namespace App\Service\Contract;

use App\DTO\Product\CreateProductDTO;
use App\DTO\Product\UpdateProductDTO;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

interface ProductServiceContract
{
    /**
     * Get all products
     *
     * @return Collection
     */
    public function getAllProducts(): Collection;

    /**
     * Get product by ID
     *
     * @param int $id
     * @return Product
     */
    public function getProductById(int $id): Product;

    /**
     * Create a new product
     *
     * @param CreateProductDTO $dto
     * @return Product
     */
    public function createProduct(CreateProductDTO $dto): Product;

    /**
     * Update product
     *
     * @param int $id
     * @param UpdateProductDTO $dto
     * @return Product
     */
    public function updateProduct(int $id, UpdateProductDTO $dto): Product;

    /**
     * Delete product
     *
     * @param int $id
     * @return bool
     */
    public function deleteProduct(int $id): bool;
}

