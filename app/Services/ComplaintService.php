<?php

namespace App\Services;

use App\Repositories\ComplaintRepository;

class ComplaintService
{
    private $complaintRepository;

    public function __construct(ComplaintRepository $complaintRepository)
    {
        $this->ComplaintRepository = $complaintRepository;
    }

    public function getAll(array $fields)
    {
        return $this->ComplaintRepository->getAll($fields);
    }

    public function getById(int $id, array $fields)
    {
        return $this->ComplaintRepository->getById($id, $fields ?? ['*']);
    }

    public function create(array $data)
    {
        return $this->ComplaintRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        $fields = ['id'];
        $complaint = $this->ComplaintRepository->getById($id, $fields);

        return $this->ComplaintRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        $fields = ['id'];
        $complaint = $this->ComplaintRepository->getById($id, $fields);

        return $this->ComplaintRepository->delete($id);
    }
}