<?php

namespace Modules\Geography\Data;

use Spatie\LaravelData\Data;

class UpdateStreetData extends Data
{
    public function __construct(
        public int $center_id,
        public string $name_en,
        public string $name_ar,
    ) {
    }

    public static function rules(): array
    {
        return [
            'center_id' => ['required', 'integer', 'exists:centers,id'],
            'name_en' => ['required', 'string', 'max:255'],
            'name_ar' => ['required', 'string', 'max:255'],
        ];
    }
}
