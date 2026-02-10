<?php

namespace Modules\Recruitment\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Recruitment\Models\Job;
use Modules\Recruitment\Models\JobApplication;

class RecruitmentSeeder extends Seeder
{
    public function run(): void
    {
        // Create 15 jobs
        Job::factory(15)->create()->each(function ($job) {
            // Create 0-5 applications per job
            JobApplication::factory(rand(0, 5))->create([
                'job_id' => $job->id
            ]);
        });
    }
}
