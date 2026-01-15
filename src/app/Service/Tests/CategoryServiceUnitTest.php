<?php

namespace App\Service\Tests;

use App\DTO\Category\CreateCategoryDTO;
use App\DTO\Category\UpdateCategoryDTO;
use App\Models\Category;
use App\Repository\Contract\CategoryRepositoryContract;
use App\Service\CategoryService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Mockery;
use Tests\UnitTestCase;

use function Pest\Faker\fake;

uses(UnitTestCase::class)
    ->group('unit', 'service', 'category');

beforeEach(function () {
    $this->repository = Mockery::mock(CategoryRepositoryContract::class);
    $this->service = new CategoryService($this->repository);
});

test('CategoryService - getAllCategories: success', function () {
    $categories = new EloquentCollection([
        new Category(['id' => 1, 'name' => 'Category 1']),
        new Category(['id' => 2, 'name' => 'Category 2']),
    ]);

    $this->repository->expects('all')
        ->andReturn($categories);

    $result = $this->service->getAllCategories();

    expect($result)->toBeInstanceOf(EloquentCollection::class)->toEqual($categories);
});

test('CategoryService - getAllCategories: empty', function () {
    $categories = new EloquentCollection([]);

    $this->repository->expects('all')
        ->andReturn($categories);

    $result = $this->service->getAllCategories();

    expect($result)->toBeInstanceOf(EloquentCollection::class)->toEqual($categories);
});

test('CategoryService - getCategoryById: success', function () {
    $id = fake()->randomDigit();
    $category = new Category([
        'id' => $id,
        'name' => 'Test Category',
    ]);

    $this->repository->expects('find')
        ->withArgs([$id])
        ->andReturn($category);

    $result = $this->service->getCategoryById($id);

    expect($result)->toBeInstanceOf(Category::class)->toEqual($category);
});

test('CategoryService - getCategoryById: not found', function () {
    $id = fake()->randomDigit();

    $this->repository->expects('find')
        ->withArgs([$id])
        ->andReturn(null);

    expect(fn () => $this->service->getCategoryById($id))
        ->toThrow(ModelNotFoundException::class);
});

test('CategoryService - createCategory: success', function () {
    $dto = new CreateCategoryDTO(name: 'Test Category');

    $category = new Category([
        'id' => 1,
        'name' => $dto->name,
    ]);

    $this->repository->expects('existsByName')
        ->withArgs([$dto->name, null])
        ->andReturn(false);

    $this->repository->expects('create')
        ->withArgs([$dto->toArray()])
        ->andReturn($category);

    $result = $this->service->createCategory($dto);

    expect($result)->toBeInstanceOf(Category::class)->toEqual($category);
});

test('CategoryService - createCategory: validation error - name exists', function () {
    $dto = new CreateCategoryDTO(name: 'Test Category');

    $this->repository->expects('existsByName')
        ->withArgs([$dto->name, null])
        ->andReturn(true);

    expect(fn () => $this->service->createCategory($dto))
        ->toThrow(ValidationException::class);
});

test('CategoryService - updateCategory: success', function () {
    $id = fake()->randomDigit();
    $category = new Category([
        'id' => $id,
        'name' => 'Test Category',
    ]);
    $dto = new UpdateCategoryDTO(name: 'Updated Category');

    $updatedCategory = new Category([
        'id' => $id,
        'name' => $dto->name,
    ]);

    $this->repository->expects('find')
        ->withArgs([$id])
        ->andReturn($category);

    $this->repository->expects('existsByName')
        ->withArgs([$dto->name, $id])
        ->andReturn(false);

    $this->repository->expects('update')
        ->withArgs([$category, $dto->toArray()])
        ->andReturn($updatedCategory);

    $result = $this->service->updateCategory($id, $dto);

    expect($result)->toBeInstanceOf(Category::class)->toEqual($updatedCategory);
});

test('CategoryService - updateCategory: not found', function () {
    $id = fake()->randomDigit();
    $dto = new UpdateCategoryDTO(name: 'Updated Category');

    $this->repository->expects('find')
        ->withArgs([$id])
        ->andReturn(null);

    expect(fn () => $this->service->updateCategory($id, $dto))
        ->toThrow(ModelNotFoundException::class);
});

test('CategoryService - updateCategory: validation error - name exists', function () {
    $id = fake()->randomDigit();
    $category = new Category([
        'id' => $id,
        'name' => 'Test Category',
    ]);
    $dto = new UpdateCategoryDTO(name: 'Updated Category');

    $this->repository->expects('find')
        ->withArgs([$id])
        ->andReturn($category);

    $this->repository->expects('existsByName')
        ->withArgs([$dto->name, $id])
        ->andReturn(true);

    expect(fn () => $this->service->updateCategory($id, $dto))
        ->toThrow(ValidationException::class);
});

test('CategoryService - deleteCategory: success', function () {
    $id = fake()->randomDigit();
    $category = new Category([
        'id' => $id,
        'name' => 'Test Category',
    ]);

    $this->repository->expects('find')
        ->withArgs([$id])
        ->andReturn($category);

    $this->repository->expects('delete')
        ->withArgs([$category])
        ->andReturn(true);

    $result = $this->service->deleteCategory($id);

    expect($result)->toBe(true);
});

test('CategoryService - deleteCategory: not found', function () {
    $id = fake()->randomDigit();

    $this->repository->expects('find')
        ->withArgs([$id])
        ->andReturn(null);

    expect(fn () => $this->service->deleteCategory($id))
        ->toThrow(ModelNotFoundException::class);
});

