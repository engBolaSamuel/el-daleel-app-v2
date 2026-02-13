<?php

namespace Modules\Recruitment\Data;

use Spatie\LaravelData\Data;

class CreateJobApplicationData extends Data
{
    public function __construct(
        public int $job_id,
        public int $user_id,
        public string $status,
        public ?string $cv_path = null,
    ) {
    }

    public static function rules(): array
    {
        return [
            'job_id' => ['required', 'integer', 'exists:merchant_jobs,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'status' => ['required', 'string', 'in:pending,accepted,rejected'],
            'cv_path' => ['nullable', 'string', 'max:255'],
        ];
    }
}
