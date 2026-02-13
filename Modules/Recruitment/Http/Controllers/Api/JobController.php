<?php

namespace Modules\Recruitment\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Recruitment\Data\CreateJobData;
use Modules\Recruitment\Data\JobResource;
use Modules\Recruitment\Data\UpdateJobData;
use Modules\Recruitment\Models\Job;
use Modules\Recruitment\Services\JobService;

class JobController extends Controller
{
    public function __construct(
        protected JobService $service
    ) {
    }

    public function index(): JsonResponse
    {
        $jobs = Job::withCount('applications')->get();
        
        return response()->json([
            'data' => JobResource::collect($jobs),
        ]);
    }

    public function store(CreateJobData $data): JsonResponse
    {
        $job = $this->service->createJob($data);
        $job->loadCount('applications');
        
        return response()->json([
            'data' => JobResource::from($job),
            'message' => 'Job created successfully',
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $job = Job::withCount('applications')->findOrFail($id);
        
        return response()->json([
            'data' => JobResource::from($job),
        ]);
    }

    public function update(int $id, UpdateJobData $data): JsonResponse
    {
        $job = $this->service->updateJob($id, $data);
        $job->loadCount('applications');
        
        return response()->json([
            'data' => JobResource::from($job),
            'message' => 'Job updated successfully',
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->deleteJob($id);
        
        return response()->json([
            'message' => 'Job deleted successfully',
        ]);
    }
}
