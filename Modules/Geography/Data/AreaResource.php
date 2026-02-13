<?php

namespace Modules\Geography\Data;

use Spatie\LaravelData\Data;
use Modules\Geography\Models\Area;

class AreaResource extends Data
{
    public function __construct(
        public int $id,
        public int $province_id,
        public string $name_en,
        public string $name_ar,
        public int $centers_count,
        public ?string $created_at,
        public ?string $updated_at,
    ) {
    }

    public static function fromModel(Area $area): self
    {
        return new self(
            id: $area->id,
            province_id: $area->province_id,
            name_en: $area->name_en,
            name_ar: $area->name_ar,
            centers_count: $area->centers_count ?? $area->centers()->count(),
            created_at: $area->created_at?->toISOString(),
            updated_at: $area->updated_at?->toISOString(),
        );
    }
}
