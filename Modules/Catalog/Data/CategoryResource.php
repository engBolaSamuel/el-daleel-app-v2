<?php

namespace Modules\Catalog\Data;

use Spatie\LaravelData\Data;
use Modules\Catalog\Models\Category;

class CategoryResource extends Data
{
    public function __construct(
        public int $id,
        public string $name_en,
        public string $name_ar,
        public string $slug,
        public int $sub_categories_count,
        public ?string $created_at,
        public ?string $updated_at,
    ) {
    }

    public static function fromModel(Category $category): self
    {
        return new self(
            id: $category->id,
            name_en: $category->name_en,
            name_ar: $category->name_ar,
            slug: $category->slug,
            sub_categories_count: $category->sub_categories_count ?? $category->subCategories()->count(),
            created_at: $category->created_at?->toISOString(),
            updated_at: $category->updated_at?->toISOString(),
        );
    }
}
