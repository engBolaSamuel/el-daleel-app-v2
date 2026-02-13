<?php

namespace Modules\Catalog\Services;

use App\Core\Services\BaseService;
use Modules\Catalog\Data\CreateProductData;
use Modules\Catalog\Data\UpdateProductData;
use Modules\Catalog\Models\Product;
use Modules\Catalog\Repositories\ProductRepositoryInterface;

class ProductService extends BaseService
{public function getAllProducts()
    {
        return Product::all();
    }

    public function createProduct(CreateProductData $data): Product
    {
        return Product::create($data->toArray());
    }

    public function updateProduct(int $id, UpdateProductData $data): Product
    {
        $product = Product::findOrFail($id);
        $product->update($data->toArray());
        return $product->fresh();
    }

    public function deleteProduct(int $id): bool
    {
        $product = Product::findOrFail($id);
        return $product->delete();
    }
}
