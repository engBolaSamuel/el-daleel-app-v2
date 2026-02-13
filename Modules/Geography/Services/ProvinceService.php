<?php

namespace Modules\Geography\Services;

use App\Core\Services\BaseService;
use Modules\Geography\Data\CreateProvinceData;
use Modules\Geography\Data\UpdateProvinceData;
use Modules\Geography\Models\Province;
use Modules\Geography\Repositories\ProvinceRepositoryInterface;

class ProvinceService extends BaseService
{
    protected $repository;

    public function __construct(ProvinceRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllProvinces()
    {
        return Province::all();
    }

    public function createProvince(CreateProvinceData $data): Province
    {
        return Province::create($data->toArray());
    }

    public function updateProvince(int $id, UpdateProvinceData $data): Province
    {
        $province = Province::findOrFail($id);
        $province->update($data->toArray());
        return $province->fresh();
    }

    public function deleteProvince(int $id): bool
    {
        $province = Province::findOrFail($id);
        return $province->delete();
    }
}
