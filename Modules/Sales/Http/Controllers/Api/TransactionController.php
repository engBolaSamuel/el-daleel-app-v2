<?php

namespace Modules\Sales\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Sales\Data\CreateTransactionData;
use Modules\Sales\Data\TransactionResource;
use Modules\Sales\Data\UpdateTransactionData;
use Modules\Sales\Models\Transaction;
use Modules\Sales\Services\TransactionService;

class TransactionController extends Controller
{
    public function __construct(
        protected TransactionService $service
    ) {
    }

    public function index(): JsonResponse
    {
        $transactions = Transaction::all();
        
        return response()->json([
            'data' => TransactionResource::collect($transactions),
        ]);
    }

    public function store(CreateTransactionData $data): JsonResponse
    {
        $transaction = $this->service->createTransaction($data);
        
        return response()->json([
            'data' => TransactionResource::from($transaction),
            'message' => 'Transaction created successfully',
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $transaction = Transaction::findOrFail($id);
        
        return response()->json([
            'data' => TransactionResource::from($transaction),
        ]);
    }

    public function update(int $id, UpdateTransactionData $data): JsonResponse
    {
        $transaction = $this->service->updateTransaction($id, $data);
        
        return response()->json([
            'data' => TransactionResource::from($transaction),
            'message' => 'Transaction updated successfully',
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->deleteTransaction($id);
        
        return response()->json([
            'message' => 'Transaction deleted successfully',
        ]);
    }
}
