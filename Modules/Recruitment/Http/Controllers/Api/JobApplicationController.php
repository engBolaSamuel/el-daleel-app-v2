<?php

namespace Modules\Recruitment\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Recruitment\Data\CreateJobApplicationData;
use Modules\Recruitment\Data\JobApplicationResource;
use Modules\Recruitment\Data\UpdateJobApplicationData;
use Modules\Recruitment\Models\JobApplication;
use Modules\Recruitment\Services\JobApplicationService;

class JobApplicationController extends Controller
{
    public function __construct(
        protected JobApplicationService $service
    ) {
    }

    public function index(): JsonResponse
    {
        $applications = JobApplication::all();
        
        return response()->json([
            'data' => JobApplicationResource::collect($applications),
        ]);
    }

    public function store(CreateJobApplicationData $data): JsonResponse
    {
        $application = $this->service->createJobApplication($data);
        
        return response()->json([
            'data' => JobApplicationResource::from($application),
            'message' => 'Job application created successfully',
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $application = JobApplication::findOrFail($id);
        
        return response()->json([
            'data' => JobApplicationResource::from($application),
        ]);
    }

    public function update(int $id, UpdateJobApplicationData $data): JsonResponse
    {
        $application = $this->service->updateJobApplication($id, $data);
        
        return response()->json([
            'data' => JobApplicationResource::from($application),
            'message' => 'Job application updated successfully',
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->deleteJobApplication($id);
        
        return response()->json([
            'message' => 'Job application deleted successfully',
        ]);
    }
}
