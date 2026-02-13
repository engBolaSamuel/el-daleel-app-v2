<?php

namespace Modules\Catalog\Data;

use Spatie\LaravelData\Data;
use Modules\Catalog\Models\Merchant;

class MerchantResource extends Data
{
    public function __construct(
        public int $id,
        public int $user_id,
        public int $sub_category_id,
        public int $street_id,
        public string $name,
        public float $commission_rate,
        public int $products_count,
        public ?string $created_at,
        public ?string $updated_at,
    ) {
    }

    public static function fromModel(Merchant $merchant): self
    {
        return new self(
            id: $merchant->id,
            user_id: $merchant->user_id,
            sub_category_id: $merchant->sub_category_id,
            street_id: $merchant->street_id,
            name: $merchant->name,
            commission_rate: $merchant->commission_rate,
            products_count: $merchant->products_count ?? $merchant->products()->count(),
            created_at: $merchant->created_at?->toISOString(),
            updated_at: $merchant->updated_at?->toISOString(),
        );
    }
}
