<?php

namespace Modules\Catalog\Services;

use App\Core\Services\BaseService;
use Modules\Catalog\Data\CreateSubCategoryData;
use Modules\Catalog\Data\UpdateSubCategoryData;
use Modules\Catalog\Models\SubCategory;
use Illuminate\Support\Str;
use Modules\Catalog\Repositories\SubCategoryRepositoryInterface;

class SubCategoryService extends BaseService
{public function getAllSubCategories()
    {
        return SubCategory::all();
    }

    public function createSubCategory(CreateSubCategoryData $data): SubCategory
    {
        return SubCategory::create($data->toArray());
    }

    public function updateSubCategory(int $id, UpdateSubCategoryData $data): SubCategory
    {
        $subCategory = SubCategory::findOrFail($id);
        $subCategory->update($data->toArray());
        return $subCategory->fresh();
    }

    public function deleteSubCategory(int $id): bool
    {
        $subCategory = SubCategory::findOrFail($id);
        return $subCategory->delete();
    }
}
