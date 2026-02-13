<?php

namespace Modules\Catalog\Data;

use Spatie\LaravelData\Data;

class UpdateMerchantData extends Data
{
    public function __construct(
        public int $user_id,
        public int $sub_category_id,
        public int $street_id,
        public string $name,
        public float $commission_rate,
    ) {
    }

    public static function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'sub_category_id' => ['required', 'integer', 'exists:merchants_sub_categories,id'],
            'street_id' => ['required', 'integer', 'exists:streets,id'],
            'name' => ['required', 'string', 'max:255'],
            'commission_rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
