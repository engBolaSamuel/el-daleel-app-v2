<?php

namespace Modules\Catalog\Services;

use App\Core\Services\BaseService;
use Modules\Catalog\Data\CreateCategoryData;
use Modules\Catalog\Data\UpdateCategoryData;
use Modules\Catalog\Models\Category;
use Illuminate\Support\Str;

class CategoryService extends BaseService
{
    public function getAllCategories()
    {
        return Category::all();
    }

    public function createCategory(CreateCategoryData $data): Category
    {
        $attributes = $data->toArray();
        $attributes['slug'] = Str::slug($data->name_en);
        
        return Category::create($attributes);
    }

    public function updateCategory(int $id, UpdateCategoryData $data): Category
    {
        $category = Category::findOrFail($id);
        
        $attributes = $data->toArray();
        $attributes['slug'] = Str::slug($data->name_en);
        
        $category->update($attributes);
        return $category->fresh();
    }

    public function deleteCategory(int $id): bool
    {
        $category = Category::findOrFail($id);
        return $category->delete();
    }
}
