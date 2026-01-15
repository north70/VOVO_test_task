<?php

namespace App\Service\Tests;

use App\DTO\Product\CreateProductDTO;
use App\DTO\Product\IndexProductDTO;
use App\DTO\Product\UpdateProductDTO;
use App\Models\Product;
use App\Repository\Contract\ProductRepositoryContract;
use App\Service\ProductService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Mockery;
use Tests\UnitTestCase;

use function Pest\Faker\fake;

uses(UnitTestCase::class)
    ->group('unit', 'service', 'product');

beforeEach(function () {
    $this->repository = Mockery::mock(ProductRepositoryContract::class);
    $this->service = new ProductService($this->repository);
});

test('ProductService - getAllProducts: success', function () {
    $products = new EloquentCollection([
        new Product(['id' => 1, 'name' => 'Product 1', 'price' => 100, 'category_id' => 1, 'in_stock' => true, 'rating' => 4.5]),
        new Product(['id' => 2, 'name' => 'Product 2', 'price' => 200, 'category_id' => 1, 'in_stock' => true, 'rating' => 4.0]),
    ]);

    $this->repository->expects('all')
        ->andReturn($products);

    $result = $this->service->getAllProducts();

    expect($result)->toBeInstanceOf(EloquentCollection::class)->toEqual($products);
});

test('ProductService - getFilteredProducts: success', function () {
    $dto = new IndexProductDTO(
        searchQuery: 'test',
        priceFrom: 100.0,
        priceTo: 1000.0,
        categoryId: 1,
        inStock: true,
        ratingFrom: 4.0,
        sort: null,
        perPage: 15
    );

    $products = collect([
        new Product(['id' => 1, 'name' => 'Product 1', 'price' => 100, 'category_id' => 1, 'in_stock' => true, 'rating' => 4.5]),
        new Product(['id' => 2, 'name' => 'Product 2', 'price' => 200, 'category_id' => 1, 'in_stock' => true, 'rating' => 4.0]),
    ]);
    $paginator = \Illuminate\Pagination\LengthAwarePaginator::make(
        $products,
        count($products),
        15,
        1
    );

    $this->repository->expects('getFiltered')
        ->withArgs([$dto])
        ->andReturn($paginator);

    $result = $this->service->getFilteredProducts($dto);

    expect($result)->toBeInstanceOf(LengthAwarePaginator::class)->toEqual($paginator);
});

test('ProductService - getProductById: success', function () {
    $id = fake()->randomDigit();
    $product = new Product([
        'id' => $id,
        'name' => 'Test Product',
        'price' => 99.99,
        'category_id' => 1,
        'in_stock' => true,
        'rating' => 4.5,
    ]);

    $this->repository->expects('find')
        ->withArgs([$id])
        ->andReturn($product);

    $result = $this->service->getProductById($id);

    expect($result)->toBeInstanceOf(Product::class)->toEqual($product);
});

test('ProductService - getProductById: not found', function () {
    $id = fake()->randomDigit();

    $this->repository->expects('find')
        ->withArgs([$id])
        ->andReturn(null);

    expect(fn () => $this->service->getProductById($id))
        ->toThrow(ModelNotFoundException::class);
});

test('ProductService - createProduct: success', function () {
    $dto = new CreateProductDTO(
        name: 'Test Product',
        price: 99.99,
        categoryId: 1,
        inStock: true,
        rating: 4.5
    );

    $product = new Product([
        'id' => 1,
        'name' => $dto->name,
        'price' => $dto->price,
        'category_id' => $dto->categoryId,
        'in_stock' => $dto->inStock,
        'rating' => $dto->rating,
    ]);

    $this->repository->expects('existsByName')
        ->withArgs([$dto->name, null])
        ->andReturn(false);

    $this->repository->expects('create')
        ->withArgs([$dto->toArray()])
        ->andReturn($product);

    $result = $this->service->createProduct($dto);

    expect($result)->toBeInstanceOf(Product::class)->toEqual($product);
});

test('ProductService - createProduct: validation error - name exists', function () {
    $dto = new CreateProductDTO(
        name: 'Test Product',
        price: 99.99,
        categoryId: 1,
        inStock: true,
        rating: 4.5
    );

    $this->repository->expects('existsByName')
        ->withArgs([$dto->name, null])
        ->andReturn(true);

    expect(fn () => $this->service->createProduct($dto))
        ->toThrow(ValidationException::class);
});

test('ProductService - updateProduct: success', function () {
    $id = fake()->randomDigit();
    $product = new Product([
        'id' => $id,
        'name' => 'Test Product',
        'price' => 99.99,
        'category_id' => 1,
        'in_stock' => true,
        'rating' => 4.5,
    ]);
    $dto = new UpdateProductDTO(
        name: 'Updated Product',
        price: 199.99,
        categoryId: 2,
        inStock: false,
        rating: 4.0
    );

    $updatedProduct = new Product([
        'id' => $id,
        'name' => $dto->name,
        'price' => $dto->price,
        'category_id' => $dto->categoryId,
        'in_stock' => $dto->inStock,
        'rating' => $dto->rating,
    ]);

    $this->repository->expects('find')
        ->withArgs([$id])
        ->andReturn($product);

    $this->repository->expects('existsByName')
        ->withArgs([$dto->name, $id])
        ->andReturn(false);

    $this->repository->expects('update')
        ->withArgs([$product, $dto->toArray()])
        ->andReturn($updatedProduct);

    $result = $this->service->updateProduct($id, $dto);

    expect($result)->toBeInstanceOf(Product::class)->toEqual($updatedProduct);
});

test('ProductService - updateProduct: not found', function () {
    $id = fake()->randomDigit();
    $dto = new UpdateProductDTO(name: 'Updated Product');

    $this->repository->expects('find')
        ->withArgs([$id])
        ->andReturn(null);

    expect(fn () => $this->service->updateProduct($id, $dto))
        ->toThrow(ModelNotFoundException::class);
});

test('ProductService - updateProduct: validation error - name exists', function () {
    $id = fake()->randomDigit();
    $product = new Product([
        'id' => $id,
        'name' => 'Test Product',
        'price' => 99.99,
        'category_id' => 1,
        'in_stock' => true,
        'rating' => 4.5,
    ]);
    $dto = new UpdateProductDTO(name: 'Updated Product');

    $this->repository->expects('find')
        ->withArgs([$id])
        ->andReturn($product);

    $this->repository->expects('existsByName')
        ->withArgs([$dto->name, $id])
        ->andReturn(true);

    expect(fn () => $this->service->updateProduct($id, $dto))
        ->toThrow(ValidationException::class);
});

test('ProductService - updateProduct: empty data returns original product', function () {
    $id = fake()->randomDigit();
    $product = new Product([
        'id' => $id,
        'name' => 'Test Product',
        'price' => 99.99,
        'category_id' => 1,
        'in_stock' => true,
        'rating' => 4.5,
    ]);
    $dto = new UpdateProductDTO();

    $this->repository->expects('find')
        ->withArgs([$id])
        ->andReturn($product);

    $result = $this->service->updateProduct($id, $dto);

    expect($result)->toBeInstanceOf(Product::class)->toEqual($product);
});

test('ProductService - deleteProduct: success', function () {
    $id = fake()->randomDigit();
    $product = new Product([
        'id' => $id,
        'name' => 'Test Product',
        'price' => 99.99,
        'category_id' => 1,
        'in_stock' => true,
        'rating' => 4.5,
    ]);

    $this->repository->expects('find')
        ->withArgs([$id])
        ->andReturn($product);

    $this->repository->expects('delete')
        ->withArgs([$product])
        ->andReturn(true);

    $result = $this->service->deleteProduct($id);

    expect($result)->toBe(true);
});

test('ProductService - deleteProduct: not found', function () {
    $id = fake()->randomDigit();

    $this->repository->expects('find')
        ->withArgs([$id])
        ->andReturn(null);

    expect(fn () => $this->service->deleteProduct($id))
        ->toThrow(ModelNotFoundException::class);
});

