<?php

namespace Modules\Catalog\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class CreateCategoryData extends Data
{
    public function __construct(
        public string $name_en,
        public string $name_ar,
        public string|Optional $slug = new Optional(),
    ) {
    }

    public static function rules(): array
    {
        return [
            'name_en' => ['required', 'string', 'max:255'],
            'name_ar' => ['required', 'string', 'max:255'],
            'slug' => ['sometimes', 'string', 'max:255', 'unique:merchants_categories,slug'],
        ];
    }
}
