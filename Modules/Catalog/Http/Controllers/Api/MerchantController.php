<?php

namespace Modules\Catalog\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Catalog\Data\CreateMerchantData;
use Modules\Catalog\Data\MerchantResource;
use Modules\Catalog\Data\UpdateMerchantData;
use Modules\Catalog\Models\Merchant;
use Modules\Catalog\Services\MerchantService;

class MerchantController extends Controller
{
    public function __construct(
        protected MerchantService $service
    ) {
    }

    public function index(): JsonResponse
    {
        $merchants = Merchant::withCount('products')->get();
        
        return response()->json([
            'data' => MerchantResource::collect($merchants),
        ]);
    }

    public function store(CreateMerchantData $data): JsonResponse
    {
        $merchant = $this->service->createMerchant($data);
        $merchant->loadCount('products');
        
        return response()->json([
            'data' => MerchantResource::from($merchant),
            'message' => 'Merchant created successfully',
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $merchant = Merchant::withCount('products')->findOrFail($id);
        
        return response()->json([
            'data' => MerchantResource::from($merchant),
        ]);
    }

    public function update(int $id, UpdateMerchantData $data): JsonResponse
    {
        $merchant = $this->service->updateMerchant($id, $data);
        $merchant->loadCount('products');
        
        return response()->json([
            'data' => MerchantResource::from($merchant),
            'message' => 'Merchant updated successfully',
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->deleteMerchant($id);
        
        return response()->json([
            'message' => 'Merchant deleted successfully',
        ]);
    }
}
