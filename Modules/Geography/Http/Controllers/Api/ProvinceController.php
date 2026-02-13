<?php

namespace Modules\Geography\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Geography\Data\CreateProvinceData;
use Modules\Geography\Data\ProvinceResource;
use Modules\Geography\Data\UpdateProvinceData;
use Modules\Geography\Models\Province;
use Modules\Geography\Services\ProvinceService;

class ProvinceController extends Controller
{
    public function __construct(
        protected ProvinceService $service
    ) {
    }

    public function index(): JsonResponse
    {
        $provinces = Province::withCount('areas')->get();
        
        return response()->json([
            'data' => ProvinceResource::collect($provinces),
        ]);
    }

    public function store(CreateProvinceData $data): JsonResponse
    {
        $province = $this->service->createProvince($data);
        $province->loadCount('areas');
        
        return response()->json([
            'data' => ProvinceResource::from($province),
            'message' => 'Province created successfully',
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $province = Province::withCount('areas')->findOrFail($id);
        
        return response()->json([
            'data' => ProvinceResource::from($province),
        ]);
    }

    public function update(int $id, UpdateProvinceData $data): JsonResponse
    {
        $province = $this->service->updateProvince($id, $data);
        $province->loadCount('areas');
        
        return response()->json([
            'data' => ProvinceResource::from($province),
            'message' => 'Province updated successfully',
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->deleteProvince($id);
        
        return response()->json([
            'message' => 'Province deleted successfully',
        ]);
    }
}
