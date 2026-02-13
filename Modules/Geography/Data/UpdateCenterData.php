<?php

namespace Modules\Geography\Data;

use Spatie\LaravelData\Data;

class UpdateCenterData extends Data
{
    public function __construct(
        public int $area_id,
        public string $name_en,
        public string $name_ar,
    ) {
    }

    public static function rules(): array
    {
        return [
            'area_id' => ['required', 'integer', 'exists:areas,id'],
            'name_en' => ['required', 'string', 'max:255'],
            'name_ar' => ['required', 'string', 'max:255'],
        ];
    }
}
