<?php

namespace Modules\Recruitment\Data;

use Spatie\LaravelData\Data;
use Modules\Recruitment\Models\JobApplication;

class JobApplicationResource extends Data
{
    public function __construct(
        public int $id,
        public int $job_id,
        public int $user_id,
        public string $status,
        public ?string $cv_path,
        public ?string $created_at,
        public ?string $updated_at,
    ) {
    }

    public static function fromModel(JobApplication $application): self
    {
        return new self(
            id: $application->id,
            job_id: $application->job_id,
            user_id: $application->user_id,
            status: $application->status,
            cv_path: $application->cv_path,
            created_at: $application->created_at?->toISOString(),
            updated_at: $application->updated_at?->toISOString(),
        );
    }
}
