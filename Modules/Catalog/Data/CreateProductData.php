<?php

namespace Modules\Catalog\Data;

use Spatie\LaravelData\Data;

class CreateProductData extends Data
{
    public function __construct(
        public int $merchant_id,
        public string $type,
        public string $name_en,
        public string $name_ar,
        public float $price,
        public int $stock_qty,
    ) {
    }

    public static function rules(): array
    {
        return [
            'merchant_id' => ['required', 'integer', 'exists:merchants,id'],
            'type' => ['required', 'string', 'in:product,service'],
            'name_en' => ['required', 'string', 'max:255'],
            'name_ar' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock_qty' => ['required', 'integer', 'min:0'],
        ];
    }
}
