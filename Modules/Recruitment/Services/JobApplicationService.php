<?php

namespace Modules\Recruitment\Services;

use App\Core\Services\BaseService;
use Modules\Recruitment\Data\CreateJobApplicationData;
use Modules\Recruitment\Data\UpdateJobApplicationData;
use Modules\Recruitment\Models\JobApplication;
use Modules\Recruitment\Repositories\JobApplicationRepositoryInterface;

class JobApplicationService extends BaseService
{public function getAllJobApplications()
    {
        return JobApplication::all();
    }

    public function createJobApplication(CreateJobApplicationData $data): JobApplication
    {
        return JobApplication::create($data->toArray());
    }

    public function updateJobApplication(int $id, UpdateJobApplicationData $data): JobApplication
    {
        $application = JobApplication::findOrFail($id);
        $application->update($data->toArray());
        return $application->fresh();
    }

    public function deleteJobApplication(int $id): bool
    {
        $jobApplication = JobApplication::findOrFail($id);
        return $jobApplication->delete();
    }
}
