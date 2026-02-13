<?php

namespace Modules\Geography\Data;

use Spatie\LaravelData\Data;

class CreateProvinceData extends Data
{
    public function __construct(
        public string $name_en,
        public string $name_ar,
    ) {
    }

    public static function rules(): array
    {
        return [
            'name_en' => ['required', 'string', 'max:255', 'unique:provinces,name_en'],
            'name_ar' => ['required', 'string', 'max:255', 'unique:provinces,name_ar'],
        ];
    }
}
