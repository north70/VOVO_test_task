<?php

namespace App\Service;

use App\DTO\Product\CreateProductDTO;
use App\DTO\Product\IndexProductDTO;
use App\DTO\Product\UpdateProductDTO;
use App\Models\Product;
use App\Repository\Contract\ProductRepositoryContract;
use App\Service\Contract\ProductServiceContract;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

class ProductService implements ProductServiceContract
{
    public function __construct(
        private readonly ProductRepositoryContract $repository
    ) {
    }

    /**
     * Get all products
     *
     * @return Collection
     */
    public function getAllProducts(): Collection
    {
        return $this->repository->all();
    }

    /**
     * Get products with filters, sorting and pagination
     *
     * @param IndexProductDTO $dto
     * @return LengthAwarePaginator
     */
    public function getFilteredProducts(IndexProductDTO $dto): LengthAwarePaginator
    {
        return $this->repository->getFiltered($dto);
    }

    /**
     * Get product by ID
     *
     * @param int $id
     * @return Product
     * @throws ModelNotFoundException
     */
    public function getProductById(int $id): Product
    {
        $product = $this->repository->find($id);
        
        if (!$product) {
            throw new ModelNotFoundException("Product with ID {$id} not found");
        }
        
        return $product;
    }

    /**
     * Create a new product
     *
     * @param CreateProductDTO $dto
     * @return Product
     * @throws ValidationException
     */
    public function createProduct(CreateProductDTO $dto): Product
    {
        if ($this->repository->existsByName($dto->name)) {
            throw ValidationException::withMessages([
                'name' => 'The product name has already been taken.',
            ]);
        }
        
        return $this->repository->create($dto->toArray());
    }

    /**
     * Update product
     *
     * @param int $id
     * @param UpdateProductDTO $dto
     * @return Product
     * @throws ModelNotFoundException
     * @throws ValidationException
     */
    public function updateProduct(int $id, UpdateProductDTO $dto): Product
    {
        $product = $this->getProductById($id);
        
        if ($dto->name !== null && $this->repository->existsByName($dto->name, $id)) {
            throw ValidationException::withMessages([
                'name' => 'The product name has already been taken.',
            ]);
        }
        
        $data = $dto->toArray();
        
        if (empty($data)) {
            return $product;
        }
        
        return $this->repository->update($product, $data);
    }

    /**
     * Delete product
     *
     * @param int $id
     * @return bool
     * @throws ModelNotFoundException
     */
    public function deleteProduct(int $id): bool
    {
        $product = $this->getProductById($id);
        return $this->repository->delete($product);
    }
}

