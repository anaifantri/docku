<?php

namespace App\Services;

use App\Repositories\DocumentationRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class DocumentationService
{
    private $documentationRepository;

    public function __construct(DocumentationRepository $documentationRepository)
    {
        $this->DocumentationRepository = $documentationRepository;
    }

    public function getAll(array $fields)
    {
        return $this->DocumentationRepository->getAll($fields);
    }

    public function getById(int $id, array $fields)
    {
        return $this->DocumentationRepository->getById($id, $fields ?? ['*']);
    }

    public function getByNumber(string $number, array $fields)
    {
        return $this->DocumentationRepository->getByNumber($number, $fields ?? ['*']);
    }

    public function create(array $data)
    {
        if (isset($data['video']) && $data['video'] instanceof UploadedFile){
            $data['video'] = $this->uploadVideo($data['video']);
        }

        return $this->DocumentationRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        $fields = ['id', 'video'];
        $documentation = $this->DocumentationRepository->getById($id, $fields);

        if (isset($data['video']) && $data['video'] instanceof UploadedFile){
            if(!empty($documentation->video)){
                $this->deleteVideo($documentation->video);
            }

            $data['video'] = $this->uploadVideo($data['video']);
        }

        return $this->DocumentationRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        $fields = ['id', 'video'];
        $documentation = $this->DocumentationRepository->getById($id, $fields);

        if ($documentation->video){
            $this->deleteVideo($documentation->video);
        }

        return $this->DocumentationRepository->delete($id);
    }

    private function uploadVideo(UploadedFile $video)
    {
        return $video->store('video', 'public');
    }

    private function deleteVideo(string $videoPath)
    {
        $relativePath = 'video/'. basename($videoPath);
        if(Storage::disk('public')->exists($relativePath)){
            Storage::disk('public')->delete($relativePath);
        }
    }
}