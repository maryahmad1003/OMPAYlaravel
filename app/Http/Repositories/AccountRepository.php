<?php

namespace App\Http\Repositories;

use App\Models\Account;
use App\Http\Repositories\Interfaces\AccountRepositoryInterface;

class AccountRepository implements AccountRepositoryInterface
{
    public function create(array $data)
    {
        return Account::create($data);
    }

    public function findById(string $id)
    {
        return Account::findOrFail($id);
    }

    public function getUserAccounts(string $userId)
    {
        return Account::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getMerchantAccount(string $merchantId)
    {
        return Account::where('merchant_id', $merchantId)
            ->first();
    }

    public function updateBalance(string $id, float $amount)
    {
        $account = $this->findById($id);
        $account->update(['balance' => $amount]);
        return $account;
    }
}