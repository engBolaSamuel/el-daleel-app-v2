<?php

namespace Modules\Geography\Data;

use Spatie\LaravelData\Data;
use Modules\Geography\Models\Street;

class StreetResource extends Data
{
    public function __construct(
        public int $id,
        public int $center_id,
        public string $name_en,
        public string $name_ar,
        public ?string $created_at,
        public ?string $updated_at,
    ) {
    }

    public static function fromModel(Street $street): self
    {
        return new self(
            id: $street->id,
            center_id: $street->center_id,
            name_en: $street->name_en,
            name_ar: $street->name_ar,
            created_at: $street->created_at?->toISOString(),
            updated_at: $street->updated_at?->toISOString(),
        );
    }
}
