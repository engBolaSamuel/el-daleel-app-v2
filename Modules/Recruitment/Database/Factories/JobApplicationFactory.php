<?php

namespace Modules\Recruitment\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Recruitment\Models\JobApplication;
use Modules\Recruitment\Models\Job;
use App\Models\User;

class JobApplicationFactory extends Factory
{
    protected $model = JobApplication::class;

    public function definition(): array
    {
        return [
            'job_id' => Job::inRandomOrder()->first()->id ?? Job::factory(),
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            'status' => $this->faker->randomElement(['applied', 'viewed', 'hired']),
            'cv_path' => null, // Placeholder
        ];
    }
}
