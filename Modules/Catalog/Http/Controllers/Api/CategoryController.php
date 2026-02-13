<?php

namespace Modules\Catalog\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Catalog\Data\CreateCategoryData;
use Modules\Catalog\Data\CategoryResource;
use Modules\Catalog\Data\UpdateCategoryData;
use Modules\Catalog\Models\Category;
use Modules\Catalog\Services\CategoryService;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $service
    ) {
    }

    public function index(): JsonResponse
    {
        $categories = Category::withCount('subCategories')->get();
        
        return response()->json([
            'data' => CategoryResource::collect($categories),
        ]);
    }

    public function store(CreateCategoryData $data): JsonResponse
    {
        $category = $this->service->createCategory($data);
        $category->loadCount('subCategories');
        
        return response()->json([
            'data' => CategoryResource::from($category),
            'message' => 'Category created successfully',
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $category = Category::withCount('subCategories')->findOrFail($id);
        
        return response()->json([
            'data' => CategoryResource::from($category),
        ]);
    }

    public function update(int $id, UpdateCategoryData $data): JsonResponse
    {
        $category = $this->service->updateCategory($id, $data);
        $category->loadCount('subCategories');
        
        return response()->json([
            'data' => CategoryResource::from($category),
            'message' => 'Category updated successfully',
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->deleteCategory($id);
        
        return response()->json([
            'message' => 'Category deleted successfully',
        ]);
    }
}
