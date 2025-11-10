<?php

namespace App\Http\Repositories;

use App\Models\Merchant;
use App\Http\Repositories\Interfaces\MerchantRepositoryInterface;

class MerchantRepository implements MerchantRepositoryInterface
{
    public function create(array $data)
    {
        return Merchant::create($data);
    }

    public function findById(string $id)
    {
        return Merchant::findOrFail($id);
    }

    public function update(string $id, array $data)
    {
        $merchant = $this->findById($id);
        $merchant->update($data);
        return $merchant;
    }

    public function delete(string $id)
    {
        $merchant = $this->findById($id);
        return $merchant->delete();
    }

    public function getAllActive()
    {
        return Merchant::where('status', 'active')
            ->orderBy('name')
            ->get();
    }
}