<?php

namespace Modules\Sales\Repositories;

use App\Core\Repositories\BaseRepository;
use Modules\Sales\Models\Transaction;

class TransactionRepository extends BaseRepository implements TransactionRepositoryInterface
{
    public function __construct(Transaction $model)
    {
        parent::__construct($model);
    }
}
