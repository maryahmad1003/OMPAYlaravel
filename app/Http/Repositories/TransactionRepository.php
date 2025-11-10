<?php

namespace App\Http\Repositories;

use App\Models\Transaction;
use App\Http\Repositories\Interfaces\TransactionRepositoryInterface;

class TransactionRepository implements TransactionRepositoryInterface
{
    public function create(array $data)
    {
        return Transaction::create($data);
    }

    public function findById(string $id)
    {
        return Transaction::findOrFail($id);
    }

    public function getUserTransactions(string $userId)
    {
        return Transaction::where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getMerchantTransactions(string $merchantId)
    {
        return Transaction::where('receiver_id', $merchantId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function updateStatus(string $id, string $status)
    {
        $transaction = $this->findById($id);
        $transaction->update(['status' => $status]);
        return $transaction;
    }
}