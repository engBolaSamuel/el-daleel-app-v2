<?php

namespace Modules\Recruitment\Repositories;

use App\Core\Repositories\BaseRepository;
use Modules\Recruitment\Models\Job;

class JobRepository extends BaseRepository implements JobRepositoryInterface
{
    public function __construct(Job $model)
    {
        parent::__construct($model);
    }
}
