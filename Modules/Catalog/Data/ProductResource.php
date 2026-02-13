<?php

namespace Modules\Catalog\Data;

use Spatie\LaravelData\Data;
use Modules\Catalog\Models\Product;

class ProductResource extends Data
{
    public function __construct(
        public int $id,
        public int $merchant_id,
        public string $type,
        public string $name_en,
        public string $name_ar,
        public float $price,
        public int $stock_qty,
        public ?string $created_at,
        public ?string $updated_at,
    ) {
    }

    public static function fromModel(Product $product): self
    {
        return new self(
            id: $product->id,
            merchant_id: $product->merchant_id,
            type: $product->type,
            name_en: $product->name_en,
            name_ar: $product->name_ar,
            price: $product->price,
            stock_qty: $product->stock_qty,
            created_at: $product->created_at?->toISOString(),
            updated_at: $product->updated_at?->toISOString(),
        );
    }
}
