<?php

namespace App\Http\Services;

use App\Http\Repositories\Interfaces\AccountRepositoryInterface;

class AccountService
{
    protected $accountRepo;

    public function __construct(AccountRepositoryInterface $accountRepo)
    {
        $this->accountRepo = $accountRepo;
    }

    public function createAccount(array $data)
    {
        return $this->accountRepo->create($data);
    }

    public function getAccountBalance(string $id)
    {
        $account = $this->accountRepo->findById($id);
        return $account->balance;
    }

    public function getUserAccounts(string $userId)
    {
        return $this->accountRepo->getUserAccounts($userId);
    }

    public function findById(string $id)
    {
        return $this->accountRepo->findById($id);
    }
}