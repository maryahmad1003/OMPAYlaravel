<?php

namespace App\Http\Services;

use App\Http\Repositories\Interfaces\MerchantRepositoryInterface;
use App\Http\Repositories\Interfaces\AccountRepositoryInterface;

class MerchantService
{
    protected $merchantRepo;
    protected $accountRepo;

    public function __construct(
        MerchantRepositoryInterface $merchantRepo,
        AccountRepositoryInterface $accountRepo
    ) {
        $this->merchantRepo = $merchantRepo;
        $this->accountRepo = $accountRepo;
    }

    public function createMerchant(array $data)
    {
        $merchant = $this->merchantRepo->create($data);

        // Créer automatiquement un compte pour le marchand
        $this->accountRepo->create([
            'account_type' => 'merchant',
            'status' => 'active',
            'currency' => 'XOF', // ou la devise par défaut
            'user_id' => $merchant->user_id,
            'merchant_id' => $merchant->id
        ]);

        return $merchant;
    }

    public function updateMerchant(string $id, array $data)
    {
        return $this->merchantRepo->update($id, $data);
    }

    public function getMerchantDetails(string $id)
    {
        $merchant = $this->merchantRepo->findById($id);
        $account = $this->accountRepo->getMerchantAccount($id);
        
        return [
            'merchant' => $merchant,
            'account' => $account
        ];
    }

    public function getAllActiveMerchants()
    {
        return $this->merchantRepo->getAllActive();
    }

    public function deleteMerchant(string $id)
    {
        return $this->merchantRepo->delete($id);
    }
}