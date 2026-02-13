<?php

namespace Modules\Sales\Data;

use Spatie\LaravelData\Data;

class UpdateOrderItemData extends Data
{
    public function __construct(
        public int $order_id,
        public int $product_id,
        public string $product_name,
        public float $price,
        public int $quantity,
        public ?array $attributes = null,
    ) {
    }

    public static function rules(): array
    {
        return [
            'order_id' => ['required', 'integer', 'exists:order_head,id'],
            'product_id' => ['required', 'integer', 'exists:merchants_products_services,id'],
            'product_name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:1'],
            'attributes' => ['nullable', 'array'],
        ];
    }
}
