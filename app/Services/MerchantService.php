<?php

namespace App\Services;

use App\Repositories\MerchantRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MerchantService
{
    private $merchantRepository;

    public function __construct(MerchantRepository $merchantRepository)
    {
        $this->merchantRepository = $merchantRepository;
    }

    public function getAll(array $fields)
    {
        return $this->merchantRepository->getAll($fields);
    }

    public function getById(int $id, array $fields)
    {
        return $this->merchantRepository->getById($id, $fields ?? ['*']);
    }

    public function create(array $data)
    {
        $lastMerchant = $this->merchantRepository->getLastMerchant();
        if(!$lastMerchant){
            $code = 1;
        }else{
            $code = (int) substr($lastMerchant->code, 4) + 1;
        }
        $newCode = 'MC-'. str_pad($code, 3, '0', STR_PAD_LEFT);

        $data['code'] = $newCode;
        
        if (isset($data['logo']) && $data['logo'] instanceof UploadedFile){
            $data['logo'] = $this->uploadLogo($data['logo']);
        }

        return $this->merchantRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        $fields = ['id', 'logo'];
        $merchant = $this->merchantRepository->getById($id, $fields);

        if (isset($data['logo']) && $data['logo'] instanceof UploadedFile){
            if(!empty($merchant->logo)){
                $this->deleteLogo($merchant->logo);
            }

            $data['logo'] = $this->uploadLogo($data['logo']);
        }

        return $this->merchantRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        $fields = ['id', 'logo'];
        $merchant = $this->merchantRepository->getById($id, $fields);

        if ($merchant->logo){
            $this->deleteLogo($merchant->logo);
        }

        return $this->merchantRepository->delete($id);
    }

    private function uploadLogo(UploadedFile $logo)
    {
        return $logo->store('merchant-logo', 'public');
    }

    private function deleteLogo(string $logoPath)
    {
        $relativePath = 'merchant-logo/'. basename($logoPath);
        if(Storage::disk('public')->exists($relativePath)){
            Storage::disk('public')->delete($relativePath);
        }
    }
}