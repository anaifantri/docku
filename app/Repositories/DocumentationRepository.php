<?php

namespace App\Repositories;

use App\Models\Documentation;

class DocumentationRepository
{
    public function getAll(array $fields){
        return Documentation::select($fields)->with('merchant')->with('user')->latest()->paginate(10);
    }

    public function getById(int $id, array $fields){
        return Documentation::select($fields)->with('merchant')->with('user')->findOrFail($id);
    }

    public function getByNumber(string $number, array $fields){
        return Documentation::select($fields)->with('merchant')->with('user')->where('shipping_number', $number)->first();
    }

    public function create(array $data){
        return Documentation::create($data);
    }

    public function update(int $id, array $data){
        $documentation = Documentation::findOrFail($id);

        $documentation->update($data);

        return $documentation;
    }

    public function delete(int $id){
        $documentation = Documentation::findOrFail($id);

        $documentation->delete();
    }
}