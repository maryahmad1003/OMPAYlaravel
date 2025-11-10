<?php

namespace App\Http\Repositories\Interfaces;

interface AccountRepositoryInterface
{
    public function create(array $data);
    public function findById(string $id);
    public function getUserAccounts(string $userId);
    public function getMerchantAccount(string $merchantId);
    public function updateBalance(string $id, float $amount);
}