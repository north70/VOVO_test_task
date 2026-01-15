<?php

namespace App\Service\Contract;

use App\DTO\Category\CreateCategoryDTO;
use App\DTO\Category\UpdateCategoryDTO;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

interface CategoryServiceContract
{
    /**
     * Get all categories
     *
     * @return Collection
     */
    public function getAllCategories(): Collection;

    /**
     * Get category by ID
     *
     * @param int $id
     * @return Category
     */
    public function getCategoryById(int $id): Category;

    /**
     * Create a new category
     *
     * @param CreateCategoryDTO $dto
     * @return Category
     */
    public function createCategory(CreateCategoryDTO $dto): Category;

    /**
     * Update category
     *
     * @param int $id
     * @param UpdateCategoryDTO $dto
     * @return Category
     */
    public function updateCategory(int $id, UpdateCategoryDTO $dto): Category;

    /**
     * Delete category
     *
     * @param int $id
     * @return bool
     */
    public function deleteCategory(int $id): bool;
}
