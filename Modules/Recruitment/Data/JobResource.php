<?php

namespace Modules\Recruitment\Data;

use Spatie\LaravelData\Data;
use Modules\Recruitment\Models\Job;

class JobResource extends Data
{
    public function __construct(
        public int $id,
        public int $merchant_id,
        public string $title,
        public string $description,
        public bool $is_active,
        public int $applications_count,
        public ?string $created_at,
        public ?string $updated_at,
    ) {
    }

    public static function fromModel(Job $job): self
    {
        return new self(
            id: $job->id,
            merchant_id: $job->merchant_id,
            title: $job->title,
            description: $job->description,
            is_active: $job->is_active,
            applications_count: $job->applications_count ?? $job->applications()->count(),
            created_at: $job->created_at?->toISOString(),
            updated_at: $job->updated_at?->toISOString(),
        );
    }
}
