<?php

namespace App\Repositories;

use App\Models\Complaint;

class ComplaintRepository
{
    public function getAll(array $fields){
        return Complaint::select($fields)->with('documentation')->with('merchant')->with('user')->latest()->paginate(10);
    }

    public function getById(int $id, array $fields){
        return Complaint::select($fields)->with('documentation')->with('merchant')->with('user')->findOrFail($id);
    }

    public function create(array $data){
        return Complaint::create($data);
    }

    public function update(int $id, array $data){
        $complaint = Complaint::findOrFail($id);

        $complaint->update($data);

        return $complaint;
    }

    public function delete(int $id){
        $complaint = Complaint::findOrFail($id);

        $complaint->delete();
    }
}