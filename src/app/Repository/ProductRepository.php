<?php

namespace App\Repository;

use App\DTO\Product\IndexProductDTO;
use App\Enums\ProductSortEnum;
use App\Models\Product;
use App\Repository\Contract\ProductRepositoryContract;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository implements ProductRepositoryContract
{
    /**
     * Get all products
     *
     * @return Collection
     */
    public function all(): Collection
    {
        return Product::all();
    }

    /**
     * Get products with filters, sorting and pagination
     *
     * @param IndexProductDTO $dto
     * @return LengthAwarePaginator
     */
    public function getFiltered(IndexProductDTO $dto): LengthAwarePaginator
    {
        $query = Product::query();

        // Search by name
        if ($dto->searchQuery !== null && !empty($dto->searchQuery)) {
            $query->where('name', 'LIKE', '%' . $dto->searchQuery . '%');
        }

        // Price filters
        if ($dto->priceFrom !== null) {
            $query->where('price', '>=', $dto->priceFrom);
        }
        if ($dto->priceTo !== null) {
            $query->where('price', '<=', $dto->priceTo);
        }

        // Category filter
        if ($dto->categoryId !== null) {
            $query->where('category_id', $dto->categoryId);
        }

        // In stock filter
        if ($dto->inStock !== null) {
            $query->where('in_stock', $dto->inStock);
        }

        // Rating filter
        if ($dto->ratingFrom !== null) {
            $query->where('rating', '>=', $dto->ratingFrom);
        }

        // Sorting
        switch ($dto->sort) {
            case ProductSortEnum::PRICE_ASC:
                $query->orderBy('price', 'asc');
                break;
            case ProductSortEnum::PRICE_DESC:
                $query->orderBy('price', 'desc');
                break;
            case ProductSortEnum::RATING_DESC:
                $query->orderBy('rating', 'desc');
                break;
            case ProductSortEnum::NEWEST:
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('id', 'asc');
                break;
        }

        return $query->paginate($dto->perPage);
    }

    /**
     * Find product by ID
     *
     * @param int $id
     * @return Product|null
     */
    public function find(int $id): ?Product
    {
        return Product::find($id);
    }

    /**
     * Create a new product
     *
     * @param array $data
     * @return Product
     */
    public function create(array $data): Product
    {
        return Product::create($data);
    }

    /**
     * Update product
     *
     * @param Product $product
     * @param array $data
     * @return Product
     */
    public function update(Product $product, array $data): Product
    {
        $product->update($data);
        return $product->fresh();
    }

    /**
     * Delete product
     *
     * @param Product $product
     * @return bool
     */
    public function delete(Product $product): bool
    {
        return $product->delete();
    }

    /**
     * Check if product with given name exists (optionally excluding an ID)
     *
     * @param string $name
     * @param int|null $excludeId
     * @return bool
     */
    public function existsByName(string $name, ?int $excludeId = null): bool
    {
        $query = Product::where('name', $name);
        
        if ($excludeId !== null) {
            $query->where('id', '!=', $excludeId);
        }
        
        return $query->exists();
    }
}

