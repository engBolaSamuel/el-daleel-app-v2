<?php

namespace Modules\Catalog\Services;

use App\Core\Services\BaseService;
use Modules\Catalog\Data\CreateMerchantData;
use Modules\Catalog\Data\UpdateMerchantData;
use Modules\Catalog\Models\Merchant;

class MerchantService extends BaseService
{public function getAllMerchants()
    {
        return Merchant::all();
    }

    public function createMerchant(CreateMerchantData $data): Merchant
    {
        return Merchant::create($data->toArray());
    }

    public function updateMerchant(int $id, UpdateMerchantData $data): Merchant
    {
        $merchant = Merchant::findOrFail($id);
        $merchant->update($data->toArray());
        return $merchant->fresh();
    }

    public function deleteMerchant(int $id): bool
    {
        $merchant = Merchant::findOrFail($id);
        return $merchant->delete();
    }
}
