<?php

namespace Modules\Geography\Data;

use Spatie\LaravelData\Data;

class UpdateAreaData extends Data
{
    public function __construct(
        public int $province_id,
        public string $name_en,
        public string $name_ar,
    ) {
    }

    public static function rules(): array
    {
        return [
            'province_id' => ['required', 'integer', 'exists:provinces,id'],
            'name_en' => ['required', 'string', 'max:255'],
            'name_ar' => ['required', 'string', 'max:255'],
        ];
    }
}
