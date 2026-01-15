<?php

namespace App\Http\Controllers\Tests;

use App\Models\Category;
use App\Service\Contract\CategoryServiceContract;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Mockery;
use Tests\UnitTestCase;

use function Pest\Faker\fake;
use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\put;

uses(UnitTestCase::class)->group('unit', 'controller', 'category');

beforeEach(function () {
    $this->categoryService = Mockery::mock(CategoryServiceContract::class);
    $this->app->instance(CategoryServiceContract::class, $this->categoryService);
});

// Tests for index() method
test('GET /api/categories: 200', function () {
    $categories = new EloquentCollection([
        new Category(['id' => 1, 'name' => 'Category 1', 'created_at' => now(), 'updated_at' => now()]),
        new Category(['id' => 2, 'name' => 'Category 2', 'created_at' => now(), 'updated_at' => now()]),
        new Category(['id' => 3, 'name' => 'Category 3', 'created_at' => now(), 'updated_at' => now()]),
    ]);

    $this->categoryService->expects('getAllCategories')
        ->andReturn($categories);

    $expectedJson = [
        'data' => $categories->map(fn (Category $category) => [
            'id' => $category->id,
            'name' => $category->name,
            'created_at' => $category->created_at?->toIso8601String(),
            'updated_at' => $category->updated_at?->toIso8601String(),
        ])->toArray()
    ];

    get(uri: '/api/categories')
        ->assertOk()
        ->assertJson($expectedJson)
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'created_at',
                    'updated_at',
                ]
            ]
        ]);
});

// Tests for create() method
test('POST /api/categories: 201', function () {
    $category = new Category([
        'id' => 1,
        'name' => 'Test Category',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->categoryService->expects('createCategory')
        ->andReturn($category);

    post(
        uri: '/api/categories',
        data: [
            'name' => 'Test Category',
        ]
    )
        ->assertStatus(201)
        ->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'created_at',
                'updated_at',
            ]
        ]);
});

test('POST /api/categories: 422', function () {
    post(uri: '/api/categories', data: [])
        ->assertStatus(422);
});

// Tests for show() method
test('GET /api/categories/{id}: 200', function () {
    $id = fake()->randomDigit();
    $category = new Category([
        'id' => $id,
        'name' => 'Test Category',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->categoryService->expects('getCategoryById')
        ->withArgs([$id])
        ->andReturn($category);

    get(uri: '/api/categories/' . $id)
        ->assertOk()
        ->assertJson([
            'data' => [
                'id' => $id,
                'name' => $category->name,
            ]
        ])
        ->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'created_at',
                'updated_at',
            ]
        ]);
});

test('GET /api/categories/{id}: 404', function () {
    $id = fake()->randomDigit();

    $this->categoryService->expects('getCategoryById')
        ->withArgs([$id])
        ->andThrow(ModelNotFoundException::class);

    get(uri: '/api/categories/' . $id)
        ->assertNotFound();
});

// Tests for update() method
test('PUT /api/categories/{id}: 200', function () {
    $id = fake()->randomDigit();
    $category = new Category([
        'id' => $id,
        'name' => 'Updated Category',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->categoryService->expects('updateCategory')
        ->andReturn($category);

    put(
        uri: '/api/categories/' . $id,
        data: [
            'name' => 'Updated Category',
        ]
    )
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'created_at',
                'updated_at',
            ]
        ]);
});

test('PUT /api/categories/{id}: 404', function () {
    $id = fake()->randomDigit();

    $this->categoryService->expects('updateCategory')
        ->andThrow(ModelNotFoundException::class);

    put(
        uri: '/api/categories/' . $id,
        data: [
            'name' => 'Updated Category',
        ]
    )
        ->assertNotFound();
});

test('PUT /api/categories/{id}: 422', function () {
    $id = fake()->randomDigit();
    $category = new Category([
        'id' => $id,
        'name' => 'Test Category',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->categoryService->expects('updateCategory')
        ->andReturn($category);

    put(uri: '/api/categories/' . $id, data: [])
        ->assertStatus(422);
});

// Tests for delete() method
test('DELETE /api/categories/{id}: 204', function () {
    $id = fake()->randomDigit();

    $this->categoryService->expects('deleteCategory')
        ->withArgs([$id])
        ->andReturn(true);

    delete(uri: '/api/categories/' . $id)
        ->assertStatus(204);
});

test('DELETE /api/categories/{id}: 404', function () {
    $id = fake()->randomDigit();

    $this->categoryService->expects('deleteCategory')
        ->withArgs([$id])
        ->andThrow(ModelNotFoundException::class);

    delete(uri: '/api/categories/' . $id)
        ->assertNotFound();
});

