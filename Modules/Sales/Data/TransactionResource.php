<?php

namespace Modules\Sales\Data;

use Spatie\LaravelData\Data;
use Modules\Sales\Models\Transaction;

class TransactionResource extends Data
{
    public function __construct(
        public int $id,
        public int $order_id,
        public float $amount,
        public string $payment_method,
        public string $status,
        public ?string $transaction_reference,
        public ?string $created_at,
        public ?string $updated_at,
    ) {
    }

    public static function fromModel(Transaction $transaction): self
    {
        return new self(
            id: $transaction->id,
            order_id: $transaction->order_id,
            amount: $transaction->amount,
            payment_method: $transaction->payment_method,
            status: $transaction->status,
            transaction_reference: $transaction->transaction_reference,
            created_at: $transaction->created_at?->toISOString(),
            updated_at: $transaction->updated_at?->toISOString(),
        );
    }
}
