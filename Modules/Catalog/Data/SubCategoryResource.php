<?php

namespace Modules\Catalog\Data;

use Spatie\LaravelData\Data;
use Modules\Catalog\Models\SubCategory;

class SubCategoryResource extends Data
{
    public function __construct(
        public int $id,
        public int $category_id,
        public string $name_en,
        public string $name_ar,
        public string $slug,
        public int $merchants_count,
        public ?string $created_at,
        public ?string $updated_at,
    ) {
    }

    public static function fromModel(SubCategory $subCategory): self
    {
        return new self(
            id: $subCategory->id,
            category_id: $subCategory->category_id,
            name_en: $subCategory->name_en,
            name_ar: $subCategory->name_ar,
            slug: $subCategory->slug,
            merchants_count: $subCategory->merchants_count ?? $subCategory->merchants()->count(),
            created_at: $subCategory->created_at?->toISOString(),
            updated_at: $subCategory->updated_at?->toISOString(),
        );
    }
}
