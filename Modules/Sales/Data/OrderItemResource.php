<?php

namespace Modules\Sales\Data;

use Spatie\LaravelData\Data;
use Modules\Sales\Models\OrderItem;

class OrderItemResource extends Data
{
    public function __construct(
        public int $id,
        public int $order_id,
        public int $product_id,
        public string $product_name,
        public float $price,
        public int $quantity,
        public ?array $attributes,
        public ?string $created_at,
        public ?string $updated_at,
    ) {
    }

    public static function fromModel(OrderItem $item): self
    {
        return new self(
            id: $item->id,
            order_id: $item->order_id,
            product_id: $item->product_id,
            product_name: $item->product_name,
            price: $item->price,
            quantity: $item->quantity,
            attributes: $item->attributes,
            created_at: $item->created_at?->toISOString(),
            updated_at: $item->updated_at?->toISOString(),
        );
    }
}
