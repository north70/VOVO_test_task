<?php

namespace App\Http\Controllers;

use App\DTO\Category\CreateCategoryDTO;
use App\DTO\Category\UpdateCategoryDTO;
use App\Http\Requests\Category\CreateCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Service\Contract\CategoryServiceContract;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryServiceContract $categoryService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $categories = $this->categoryService->getAllCategories();
        
        return CategoryResource::collection($categories)->response();
    }

    /**
     * Create a new category.
     */
    public function create(CreateCategoryRequest $request): JsonResponse
    {
        $dto = new CreateCategoryDTO(
            name: $request->getName()
        );
        $category = $this->categoryService->createCategory($dto);
        
        return (new CategoryResource($category))->response()->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $category = $this->categoryService->getCategoryById($id);
        
        return (new CategoryResource($category))->response();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, int $id): JsonResponse
    {
        $dto = new UpdateCategoryDTO(
            name: $request->getName()
        );
        $category = $this->categoryService->updateCategory($id, $dto);
        
        return (new CategoryResource($category))->response();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Request $request, int $id): JsonResponse
    {
        $this->categoryService->deleteCategory($id);
        
        return response()->json(null, 204);
    }
}
