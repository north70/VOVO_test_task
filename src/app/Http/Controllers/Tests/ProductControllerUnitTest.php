<?php

namespace App\Http\Controllers\Tests;

use App\Models\Product;
use App\Service\Contract\ProductServiceContract;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Mockery;
use Tests\UnitTestCase;

use function Pest\Faker\fake;
use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\put;

uses(UnitTestCase::class)->group('unit', 'controller', 'product');

beforeEach(function () {
    $this->productService = Mockery::mock(ProductServiceContract::class);
    $this->app->instance(ProductServiceContract::class, $this->productService);
});

// Tests for index() method
test('GET /api/products: 200', function () {
    $products = collect([
        new Product(['id' => 1, 'name' => 'Product 1', 'price' => 100, 'category_id' => 1, 'in_stock' => true, 'rating' => 4.5, 'created_at' => now(), 'updated_at' => now()]),
        new Product(['id' => 2, 'name' => 'Product 2', 'price' => 200, 'category_id' => 1, 'in_stock' => true, 'rating' => 4.0, 'created_at' => now(), 'updated_at' => now()]),
        new Product(['id' => 3, 'name' => 'Product 3', 'price' => 300, 'category_id' => 1, 'in_stock' => true, 'rating' => 4.2, 'created_at' => now(), 'updated_at' => now()]),
    ]);
    $paginator = \Illuminate\Pagination\LengthAwarePaginator::make(
        $products,
        count($products),
        15,
        1
    );

    $this->productService->expects('getFilteredProducts')
        ->andReturn($paginator);

    get(uri: '/api/products')
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'price',
                    'category_id',
                    'in_stock',
                    'rating',
                    'created_at',
                    'updated_at',
                ]
            ],
            'links',
            'meta',
        ]);
});

// Tests for create() method
test('POST /api/products: 201', function () {
    $product = new Product([
        'id' => 1,
        'name' => 'Test Product',
        'price' => 99.99,
        'category_id' => 1,
        'in_stock' => true,
        'rating' => 4.5,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->productService->expects('createProduct')
        ->andReturn($product);

    post(
        uri: '/api/products',
        data: [
            'name' => 'Test Product',
            'price' => 99.99,
            'category_id' => 1,
            'in_stock' => true,
            'rating' => 4.5,
        ]
    )
        ->assertStatus(201)
        ->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'price',
                'category_id',
                'in_stock',
                'rating',
                'created_at',
                'updated_at',
            ]
        ]);
});

test('POST /api/products: 422', function () {
    post(uri: '/api/products', data: [])
        ->assertStatus(422);
});

// Tests for show() method
test('GET /api/products/{id}: 200', function () {
    $id = fake()->randomDigit();
    $product = new Product([
        'id' => $id,
        'name' => 'Test Product',
        'price' => 99.99,
        'category_id' => 1,
        'in_stock' => true,
        'rating' => 4.5,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->productService->expects('getProductById')
        ->withArgs([$id])
        ->andReturn($product);

    get(uri: '/api/products/' . $id)
        ->assertOk()
        ->assertJson([
            'data' => [
                'id' => $id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'category_id' => $product->category_id,
                'in_stock' => $product->in_stock,
                'rating' => $product->rating,
            ]
        ])
        ->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'price',
                'category_id',
                'in_stock',
                'rating',
                'created_at',
                'updated_at',
            ]
        ]);
});

test('GET /api/products/{id}: 404', function () {
    $id = fake()->randomDigit();

    $this->productService->expects('getProductById')
        ->withArgs([$id])
        ->andThrow(ModelNotFoundException::class);

    get(uri: '/api/products/' . $id)
        ->assertNotFound();
});

// Tests for update() method
test('PUT /api/products/{id}: 200', function () {
    $id = fake()->randomDigit();
    $product = new Product([
        'id' => $id,
        'name' => 'Updated Product',
        'price' => 199.99,
        'category_id' => 1,
        'in_stock' => true,
        'rating' => 4.0,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->productService->expects('updateProduct')
        ->andReturn($product);

    put(
        uri: '/api/products/' . $id,
        data: [
            'name' => 'Updated Product',
            'price' => 199.99,
            'category_id' => 1,
            'in_stock' => true,
            'rating' => 4.0,
        ]
    )
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'price',
                'category_id',
                'in_stock',
                'rating',
                'created_at',
                'updated_at',
            ]
        ]);
});

test('PUT /api/products/{id}: 404', function () {
    $id = fake()->randomDigit();

    $this->productService->expects('updateProduct')
        ->andThrow(ModelNotFoundException::class);

    put(
        uri: '/api/products/' . $id,
        data: [
            'name' => 'Updated Product',
        ]
    )
        ->assertNotFound();
});

test('PUT /api/products/{id}: 422', function () {
    $id = fake()->randomDigit();
    $product = new Product([
        'id' => $id,
        'name' => 'Test Product',
        'price' => 99.99,
        'category_id' => 1,
        'in_stock' => true,
        'rating' => 4.5,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->productService->expects('updateProduct')
        ->andReturn($product);

    put(uri: '/api/products/' . $id, data: ['price' => 'invalid'])
        ->assertStatus(422);
});

// Tests for delete() method
test('DELETE /api/products/{id}: 204', function () {
    $id = fake()->randomDigit();

    $this->productService->expects('deleteProduct')
        ->withArgs([$id])
        ->andReturn(true);

    delete(uri: '/api/products/' . $id)
        ->assertStatus(204);
});

test('DELETE /api/products/{id}: 404', function () {
    $id = fake()->randomDigit();

    $this->productService->expects('deleteProduct')
        ->withArgs([$id])
        ->andThrow(ModelNotFoundException::class);

    delete(uri: '/api/products/' . $id)
        ->assertNotFound();
});

