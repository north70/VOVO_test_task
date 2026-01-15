<?php

namespace App\Repository\Contract;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

interface CategoryRepositoryContract
{
    /**
     * Get all categories
     *
     * @return Collection
     */
    public function all(): Collection;

    /**
     * Find category by ID
     *
     * @param int $id
     * @return Category|null
     */
    public function find(int $id): ?Category;

    /**
     * Create a new category
     *
     * @param array $data
     * @return Category
     */
    public function create(array $data): Category;

    /**
     * Update category
     *
     * @param Category $category
     * @param array $data
     * @return Category
     */
    public function update(Category $category, array $data): Category;

    /**
     * Delete category
     *
     * @param Category $category
     * @return bool
     */
    public function delete(Category $category): bool;

    /**
     * Check if category with given name exists (optionally excluding an ID)
     *
     * @param string $name
     * @param int|null $excludeId
     * @return bool
     */
    public function existsByName(string $name, ?int $excludeId = null): bool;
}
