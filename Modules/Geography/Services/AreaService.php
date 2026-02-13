<?php

namespace Modules\Geography\Services;

use App\Core\Services\BaseService;
use Modules\Geography\Data\CreateAreaData;
use Modules\Geography\Data\UpdateAreaData;
use Modules\Geography\Models\Area;

class AreaService extends BaseService
{
    protected $repository;

    public function __construct(AreaRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllAreas()
    {
        return Area::all();
    }

    public function createArea(CreateAreaData $data): Area
    {
        return Area::create($data->toArray());
    }

    public function updateArea(int $id, UpdateAreaData $data): Area
    {
        $area = Area::findOrFail($id);
        $area->update($data->toArray());
        return $area->fresh();
    }

    public function deleteArea(int $id): bool
    {
        $area = Area::findOrFail($id);
        return $area->delete();
    }
}
