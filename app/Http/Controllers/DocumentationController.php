<?php

namespace App\Http\Controllers;

use App\Http\Requests\DocumentationRequest;
use App\Http\Resources\DocumentationResource;
use App\Services\DocumentationService;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DocumentationController extends Controller
{
    private $documentationService;

    public function __construct(DocumentationService $documentationService)
    {
        $this->documentationService = $documentationService;
    }
    
    public function index()
    {
        $fields = ['id', 'shipping_number', 'video', 'user_id', 'merchant_id', 'created_at'];

        $documentations = $this->documentationService->getAll($fields);

        return response()->json(DocumentationResource::collection($documentations));
    }

    public function show(int $id){
        try {
            $fields = ['id', 'shipping_number', 'video', 'user_id', 'merchant_id', 'created_at'];

            $documentation = $this->documentationService->getById($id, $fields);

            return response()->json(new DocumentationResource($documentation));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Documentation not found'
            ], 404);
        }
    }

    public function tracking(string $number){
        try {
            $fields = ['id', 'shipping_number', 'video', 'user_id', 'merchant_id', 'created_at'];

            $documentation = $this->documentationService->getByNumber($number, $fields);

            return response()->json(new DocumentationResource($documentation));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Documentation not found'
            ], 404);
        }
    }

    public function store(DocumentationRequest $request)
    {
         $request->validate([
        'video' => [
            'required',
            'file',
            'mimes:mp4,mov,webm', 
            'max:20480',
        ],
    ]);
    $validateData = $request->validated();
    $validateData['video'] = $request->video;

        $documentation = $this->documentationService->create($validateData);

        return response()->json(new DocumentationResource([
            'documentation' => $documentation, 
            ]), 201);
    }

    public function update(DocumentationRequest $request, int $id)
    {
        if($request->video){
            $request->validate([
                'video' => [
                    'required',
                    'file',
                    'mimes:mp4,mov,webm', 
                    'max:20480',
                ],
            ]);
        }
        try {
            
            $validateData = $request->validated();
            if($request->video){
                $validateData['video'] = $request->video;
            }
            $documentation = $this->documentationService->update($id, $validateData);
            
            return response()->json(new DocumentationResource($documentation));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Documentation not found'
            ], 404);
        }
    }

    public function destroy(int $id)
    {
        try {
            $this->documentationService->delete($id);
            return response()->json([
                'message' => 'Documentation delete successfuly'
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Documentation not found'
            ], 404);
        }
    }
}
