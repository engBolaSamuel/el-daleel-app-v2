<?php

namespace Modules\Geography\Data;

use Spatie\LaravelData\Data;
use Modules\Geography\Models\Province;

class ProvinceResource extends Data
{
    public function __construct(
        public int $id,
        public string $name_en,
        public string $name_ar,
        public int $areas_count,
        public ?string $created_at,
        public ?string $updated_at,
    ) {
    }

    public static function fromModel(Province $province): self
    {
        return new self(
            id: $province->id,
            name_en: $province->name_en,
            name_ar: $province->name_ar,
            areas_count: $province->areas_count ?? $province->areas()->count(),
            created_at: $province->created_at?->toISOString(),
            updated_at: $province->updated_at?->toISOString(),
        );
    }
}
