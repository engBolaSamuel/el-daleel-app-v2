<?php

namespace Modules\Catalog\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Catalog\Data\CreateProductData;
use Modules\Catalog\Data\ProductResource;
use Modules\Catalog\Data\UpdateProductData;
use Modules\Catalog\Models\Product;
use Modules\Catalog\Services\ProductService;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $service
    ) {
    }

    public function index(): JsonResponse
    {
        $products = Product::all();
        
        return response()->json([
            'data' => ProductResource::collect($products),
        ]);
    }

    public function store(CreateProductData $data): JsonResponse
    {
        $product = $this->service->createProduct($data);
        
        return response()->json([
            'data' => ProductResource::from($product),
            'message' => 'Product created successfully',
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $product = Product::findOrFail($id);
        
        return response()->json([
            'data' => ProductResource::from($product),
        ]);
    }

    public function update(int $id, UpdateProductData $data): JsonResponse
    {
        $product = $this->service->updateProduct($id, $data);
        
        return response()->json([
            'data' => ProductResource::from($product),
            'message' => 'Product updated successfully',
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->deleteProduct($id);
        
        return response()->json([
            'message' => 'Product deleted successfully',
        ]);
    }
}
