<?php

namespace Modules\Geography\Services;

use App\Core\Services\BaseService;
use Modules\Geography\Data\CreateCenterData;
use Modules\Geography\Data\UpdateCenterData;
use Modules\Geography\Models\Center;
use Modules\Geography\Repositories\CenterRepositoryInterface;

class CenterService extends BaseService
{
    protected $repository;

    public function __construct(CenterRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllCenters()
    {
        return Center::all();
    }

    public function createCenter(CreateCenterData $data): Center
    {
        return Center::create($data->toArray());
    }

    public function updateCenter(int $id, UpdateCenterData $data): Center
    {
        $center = Center::findOrFail($id);
        $center->update($data->toArray());
        return $center->fresh();
    }

    public function deleteCenter(int $id): bool
    {
        $center = Center::findOrFail($id);
        return $center->delete();
    }
}
