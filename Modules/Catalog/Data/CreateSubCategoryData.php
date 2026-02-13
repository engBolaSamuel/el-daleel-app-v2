<?php

namespace Modules\Catalog\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class CreateSubCategoryData extends Data
{
    public function __construct(
        public int $category_id,
        public string $name_en,
        public string $name_ar,
        public string|Optional $slug = new Optional(),
    ) {
    }

    public static function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:merchants_categories,id'],
            'name_en' => ['required', 'string', 'max:255'],
            'name_ar' => ['required', 'string', 'max:255'],
            'slug' => ['sometimes', 'string', 'max:255', 'unique:merchants_sub_categories,slug'],
        ];
    }
}
