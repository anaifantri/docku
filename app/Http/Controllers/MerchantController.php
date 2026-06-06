<?php

namespace App\Http\Controllers;

use App\Http\Requests\MerchantRequest;
use App\Http\Resources\MerchantResource;
use App\Services\MerchantService;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class MerchantController extends Controller
{
    private $merchantService;

    public function __construct(MerchantService $merchantService)
    {
        $this->merchantService = $merchantService;
    }
    
    public function index()
    {
        $fields = ['id', 'code', 'name', 'address', 'email', 'phone', 'mobile', 'logo'];

        $merchants = $this->merchantService->getAll($fields);

        return response()->json(MerchantResource::collection($merchants));
    }

    public function show(int $id){
        try {
            $fields = ['id', 'code', 'name', 'address', 'email', 'phone', 'mobile', 'logo'];

            $merchant = $this->merchantService->getById($id, $fields);

            return response()->json(new MerchantResource($merchant));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Merchant not found'
            ], 404);
        }
    }

    public function store(MerchantRequest $request)
    {
        $merchant = $this->merchantService->create($request->validated());

        return response()->json(new MerchantResource([
            'merchant' => $merchant, 
            ]), 201);
    }

    public function update(MerchantRequest $request, int $id)
    {
        try {
            $merchant = $this->merchantService->update($id, $request->validated());
            
            return response()->json(new MerchantResource($merchant));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Merchant not found'
            ], 404);
        }
    }

    public function destroy(int $id)
    {
        try {
            $this->merchantService->delete($id);
            return response()->json([
                'message' => 'Merchant delete successfuly'
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Merchant not found'
            ], 404);
        }
    }
}
