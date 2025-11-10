<?php

namespace App\Http\Repositories\Interfaces;

interface TransactionRepositoryInterface
{
    public function create(array $data);
    public function findById(string $id);
    public function getUserTransactions(string $userId);
    public function getMerchantTransactions(string $merchantId);
    public function updateStatus(string $id, string $status);
}