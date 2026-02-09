<?php

namespace Modules\Catalog\Services;

use App\Core\Services\BaseService;
use Modules\Catalog\Repositories\MerchantRepositoryInterface;

class MerchantService extends BaseService
{
    protected $repository;

    public function __construct(MerchantRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
}
