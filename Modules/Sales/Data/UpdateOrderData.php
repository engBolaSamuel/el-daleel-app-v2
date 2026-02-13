<?php

namespace Modules\Sales\Data;

use Spatie\LaravelData\Data;

class UpdateOrderData extends Data
{
    public function __construct(
        public int $user_id,
        public int $merchant_id,
        public float $grand_total,
        public string $status,
        public string $payment_status,
        public ?string $shipping_address = null,
    ) {
    }

    public static function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'merchant_id' => ['required', 'integer', 'exists:merchants,id'],
            'grand_total' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'in:pending,processing,completed,cancelled'],
            'payment_status' => ['required', 'string', 'in:pending,paid,failed,refunded'],
            'shipping_address' => ['nullable', 'string'],
        ];
    }
}
