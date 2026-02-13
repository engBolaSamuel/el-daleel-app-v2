<?php

namespace Modules\Recruitment\Data;

use Spatie\LaravelData\Data;

class UpdateJobData extends Data
{
    public function __construct(
        public int $merchant_id,
        public string $title,
        public string $description,
        public bool $is_active,
    ) {
    }

    public static function rules(): array
    {
        return [
            'merchant_id' => ['required', 'integer', 'exists:merchants,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
