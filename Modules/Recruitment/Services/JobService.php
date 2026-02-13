<?php

namespace Modules\Recruitment\Services;

use App\Core\Services\BaseService;
use Modules\Recruitment\Data\CreateJobData;
use Modules\Recruitment\Data\UpdateJobData;
use Modules\Recruitment\Models\Job;
use Modules\Recruitment\Repositories\JobRepositoryInterface;

class JobService extends BaseService
{public function getAllJobs()
    {
        return Job::all();
    }

    public function createJob(CreateJobData $data): Job
    {
        return Job::create($data->toArray());
    }

    public function updateJob(int $id, UpdateJobData $data): Job
    {
        $job = Job::findOrFail($id);
        $job->update($data->toArray());
        return $job->fresh();
    }

    public function deleteJob(int $id): bool
    {
        $job = Job::findOrFail($id);
        return $job->delete();
    }
}
