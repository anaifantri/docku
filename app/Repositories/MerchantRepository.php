<?php

namespace App\Repositories;

use App\Models\Merchant;

class MerchantRepository
{
    public function getAll(array $fields){
        return Merchant::select($fields)->latest()->paginate(10);
    }

    public function getById(int $id, array $fields){
        return Merchant::select($fields)->findOrFail($id);
    }

    public function getLastMerchant(){
        return Merchant::orderBy('code', 'desc')->first();
    }

    public function create(array $data){
        return Merchant::create($data);
    }

    public function update(int $id, array $data){
        $merchant = Merchant::findOrFail($id);

        $merchant->update($data);

        return $merchant;
    }

    public function delete(int $id){
        $merchant = Merchant::findOrFail($id);

        $merchant->delete();
    }
}