<?php

namespace Modules\Geography\Data;

use Modules\Geography\Models\Center;
use Spatie\LaravelData\Data;

class CenterResource extends Data
{
    public function __construct(
        public int $id,
        public int $area_id,
        public string $name_en,
        public string $name_ar,
        public int $streets_count,
        public ?string $created_at,
        public ?string $updated_at,
    ) {}

    public static function fromModel(Center $center): self
    {
        return new self(
            id: $center->id,
            area_id: $center->area_id,
            name_en: $center->name_en,
            name_ar: $center->name_ar,
            streets_count: $center->streets_count ?? $center->streets()->count(),
            created_at: $center->created_at?->toISOString(),
            updated_at: $center->updated_at?->toISOString(),
        );
    }
}
