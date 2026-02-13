<?php

namespace Modules\Sales\Data;

use Spatie\LaravelData\Data;

class UpdateTransactionData extends Data
{
    public function __construct(
        public int $order_id,
        public float $amount,
        public string $payment_method,
        public string $status,
        public ?string $transaction_reference = null,
    ) {
    }

    public static function rules(): array
    {
        return [
            'order_id' => ['required', 'integer', 'exists:order_head,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'string', 'max:50'],
            'status' => ['required', 'string', 'in:pending,completed,failed,refunded'],
            'transaction_reference' => ['nullable', 'string', 'max:255'],
        ];
    }
}
