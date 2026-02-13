<?php

namespace Modules\Sales\Services;

use App\Core\Services\BaseService;
use Modules\Sales\Data\CreateTransactionData;
use Modules\Sales\Data\UpdateTransactionData;
use Modules\Sales\Models\Transaction;
use Modules\Sales\Repositories\TransactionRepositoryInterface;

class TransactionService extends BaseService
{public function getAllTransactions()
    {
        return Transaction::all();
    }

    public function createTransaction(CreateTransactionData $data): Transaction
    {
        return Transaction::create($data->toArray());
    }

    public function updateTransaction(int $id, UpdateTransactionData $data): Transaction
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->update($data->toArray());
        return $transaction->fresh();
    }

    public function deleteTransaction(int $id): bool
    {
        $transaction = Transaction::findOrFail($id);
        return $transaction->delete();
    }
}
