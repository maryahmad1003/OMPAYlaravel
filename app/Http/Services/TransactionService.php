<?php

namespace App\Http\Services;

use App\Http\Repositories\Interfaces\TransactionRepositoryInterface;
use App\Http\Repositories\Interfaces\AccountRepositoryInterface;
use Illuminate\Support\Facades\DB;

class TransactionService
{
    protected $transactionRepo;
    protected $accountRepo;

    public function __construct(
        TransactionRepositoryInterface $transactionRepo,
        AccountRepositoryInterface $accountRepo
    ) {
        $this->transactionRepo = $transactionRepo;
        $this->accountRepo = $accountRepo;
    }

    public function getUserTransactions(string $userId)
    {
        return $this->transactionRepo->getUserTransactions($userId);
    }

    public function getTransactionDetails(string $id)
    {
        return $this->transactionRepo->findById($id);
    }

    public function createTransfer(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Vérifier les soldes
            $senderAccount = $this->accountRepo->findById($data['sender_account_id']);
            if ($senderAccount->balance < $data['amount']) {
                throw new \Exception('Insufficient funds');
            }

            // Créer la transaction
            $transaction = $this->transactionRepo->create([
                'type' => 'transfer',
                'amount' => $data['amount'],
                'status' => 'completed',
                'sender_id' => $data['sender_id'],
                'receiver_id' => $data['receiver_id'],
                'description' => $data['description'] ?? null
            ]);

            // Mettre à jour les soldes
            $this->accountRepo->updateBalance(
                $data['sender_account_id'],
                $senderAccount->balance - $data['amount']
            );

            $receiverAccount = $this->accountRepo->findById($data['receiver_account_id']);
            $this->accountRepo->updateBalance(
                $data['receiver_account_id'],
                $receiverAccount->balance + $data['amount']
            );

            return $transaction;
        });
    }

    public function createPayment(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Logique similaire au transfert mais avec des règles spécifiques aux paiements
            // Par exemple, vérification du marchand, commissions, etc.
        });
    }
}