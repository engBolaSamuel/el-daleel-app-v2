<?php

namespace Modules\Geography\Services;

use App\Core\Services\BaseService;
use Modules\Geography\Data\CreateStreetData;
use Modules\Geography\Data\UpdateStreetData;
use Modules\Geography\Models\Street;
use Modules\Geography\Repositories\StreetRepositoryInterface;

class StreetService extends BaseService
{
    protected $repository;

    public function __construct(StreetRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllStreets()
    {
        return Street::all();
    }

    public function createStreet(CreateStreetData $data): Street
    {
        return Street::create($data->toArray());
    }

    public function updateStreet(int $id, UpdateStreetData $data): Street
    {
        $street = Street::findOrFail($id);
        $street->update($data->toArray());
        return $street->fresh();
    }

    public function deleteStreet(int $id): bool
    {
        $street = Street::findOrFail($id);
        return $street->delete();
    }
}
