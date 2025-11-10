<?php

namespace App\Http\Repositories\Interfaces;

interface MerchantRepositoryInterface
{
    public function create(array $data);
    public function findById(string $id);
    public function update(string $id, array $data);
    public function delete(string $id);
    public function getAllActive();
}