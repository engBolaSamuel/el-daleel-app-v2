<?php

namespace Modules\Sales\Data;

use Spatie\LaravelData\Data;
use Modules\Sales\Models\Order;

class OrderResource extends Data
{
    public function __construct(
        public int $id,
        public int $user_id,
        public int $merchant_id,
        public float $grand_total,
        public string $status,
        public string $payment_status,
        public ?string $shipping_address,
        public int $items_count,
        public ?string $created_at,
        public ?string $updated_at,
    ) {
    }

    public static function fromModel(Order $order): self
    {
        return new self(
            id: $order->id,
            user_id: $order->user_id,
            merchant_id: $order->merchant_id,
            grand_total: $order->grand_total,
            status: $order->status,
            payment_status: $order->payment_status,
            shipping_address: $order->shipping_address,
            items_count: $order->items_count ?? $order->items()->count(),
            created_at: $order->created_at?->toISOString(),
            updated_at: $order->updated_at?->toISOString(),
        );
    }
}
