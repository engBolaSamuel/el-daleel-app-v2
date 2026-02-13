<?php

namespace Modules\Catalog\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Catalog\Data\CreateSubCategoryData;
use Modules\Catalog\Data\SubCategoryResource;
use Modules\Catalog\Data\UpdateSubCategoryData;
use Modules\Catalog\Models\SubCategory;
use Modules\Catalog\Services\SubCategoryService;

class SubCategoryController extends Controller
{
    public function __construct(
        protected SubCategoryService $service
    ) {
    }

    public function index(): JsonResponse
    {
        $subCategories = SubCategory::withCount('merchants')->get();
        
        return response()->json([
            'data' => SubCategoryResource::collect($subCategories),
        ]);
    }

    public function store(CreateSubCategoryData $data): JsonResponse
    {
        $subCategory = $this->service->createSubCategory($data);
        $subCategory->loadCount('merchants');
        
        return response()->json([
            'data' => SubCategoryResource::from($subCategory),
            'message' => 'SubCategory created successfully',
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $subCategory = SubCategory::withCount('merchants')->findOrFail($id);
        
        return response()->json([
            'data' => SubCategoryResource::from($subCategory),
        ]);
    }

    public function update(int $id, UpdateSubCategoryData $data): JsonResponse
    {
        $subCategory = $this->service->updateSubCategory($id, $data);
        $subCategory->loadCount('merchants');
        
        return response()->json([
            'data' => SubCategoryResource::from($subCategory),
            'message' => 'SubCategory updated successfully',
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->deleteSubCategory($id);
        
        return response()->json([
            'message' => 'SubCategory deleted successfully',
        ]);
    }
}
