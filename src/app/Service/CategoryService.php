<?php

namespace App\Service;

use App\DTO\Category\CreateCategoryDTO;
use App\DTO\Category\UpdateCategoryDTO;
use App\Models\Category;
use App\Repository\Contract\CategoryRepositoryContract;
use App\Service\Contract\CategoryServiceContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

class CategoryService implements CategoryServiceContract
{
    public function __construct(
        private readonly CategoryRepositoryContract $repository
    ) {
    }

    /**
     * Get all categories
     *
     * @return Collection
     */
    public function getAllCategories(): Collection
    {
        return $this->repository->all();
    }

    /**
     * Get category by ID
     *
     * @param int $id
     * @return Category
     * @throws ModelNotFoundException
     */
    public function getCategoryById(int $id): Category
    {
        $category = $this->repository->find($id);

        if (!$category) {
            throw new ModelNotFoundException("Category with ID {$id} not found");
        }

        return $category;
    }

    /**
     * Create a new category
     *
     * @param CreateCategoryDTO $dto
     * @return Category
     * @throws ValidationException
     */
    public function createCategory(CreateCategoryDTO $dto): Category
    {
        $existsCategoryByName = $this->repository->existsByName($dto->name);
        if ($existsCategoryByName) {
            throw ValidationException::withMessages([
                'name' => 'The category name has already been taken.',
            ]);
        }

        return $this->repository->create($dto->toArray());
    }

    /**
     * Update category
     *
     * @param int $id
     * @param UpdateCategoryDTO $dto
     * @return Category
     * @throws ModelNotFoundException
     * @throws ValidationException
     */
    public function updateCategory(int $id, UpdateCategoryDTO $dto): Category
    {
        $category = $this->getCategoryById($id);

        if ($this->repository->existsByName($dto->name, $id)) {
            throw ValidationException::withMessages([
                'name' => 'The category name has already been taken.',
            ]);
        }

        return $this->repository->update($category, $dto->toArray());
    }

    /**
     * Delete category
     *
     * @param int $id
     * @return bool
     * @throws ModelNotFoundException
     */
    public function deleteCategory(int $id): bool
    {
        $category = $this->getCategoryById($id);
        return $this->repository->delete($category);
    }
}
