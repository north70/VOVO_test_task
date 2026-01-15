<?php

namespace App\Repository\Contract;

use App\DTO\Product\IndexProductDTO;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ProductRepositoryContract
{
    /**
     * Get all products
     *
     * @return Collection
     */
    public function all(): Collection;

    /**
     * Get products with filters, sorting and pagination
     *
     * @param IndexProductDTO $dto
     * @return LengthAwarePaginator
     */
    public function getFiltered(IndexProductDTO $dto): LengthAwarePaginator;

    /**
     * Find product by ID
     *
     * @param int $id
     * @return Product|null
     */
    public function find(int $id): ?Product;

    /**
     * Create a new product
     *
     * @param array $data
     * @return Product
     */
    public function create(array $data): Product;

    /**
     * Update product
     *
     * @param Product $product
     * @param array $data
     * @return Product
     */
    public function update(Product $product, array $data): Product;

    /**
     * Delete product
     *
     * @param Product $product
     * @return bool
     */
    public function delete(Product $product): bool;

    /**
     * Check if product with given name exists (optionally excluding an ID)
     *
     * @param string $name
     * @param int|null $excludeId
     * @return bool
     */
    public function existsByName(string $name, ?int $excludeId = null): bool;
}

