<?php

namespace App\Http\Controllers;

use App\Http\Requests\ComplaintRequest;
use App\Http\Resources\ComplaintResource;
use App\Services\ComplaintService;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ComplaintController extends Controller
{
    private $complaintService;

    public function __construct(ComplaintService $complaintService)
    {
        $this->complaintService = $complaintService;
    }
    
    public function index()
    {
        $fields = ['id', 'documentation_id', 'merchant_id', 'user_id', 'date', 'note', 'created_at'];

        $complaint = $this->complaintService->getAll($fields);

        return response()->json(ComplaintResource::collection($complaint));
    }

    public function show(int $id){
        try {
            $fields = ['id', 'documentation_id', 'merchant_id', 'user_id', 'date', 'note', 'created_at'];

            $complaint = $this->complaintService->getById($id, $fields);

            return response()->json(new ComplaintResource($complaint));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Complaint not found'
            ], 404);
        }
    }

    public function store(ComplaintRequest $request)
    {
        $complaint = $this->complaintService->create($request->validated());

        return response()->json(new ComplaintResource([
            'merchant' => $complaint, 
            ]), 201);
    }

    public function update(ComplaintRequest $request, int $id)
    {
        try {
            $complaint = $this->complaintService->update($id, $request->validated());
            
            return response()->json(new ComplaintResource($complaint));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Complaint not found'
            ], 404);
        }
    }

    public function destroy(int $id)
    {
        try {
            $this->complaintService->delete($id);
            return response()->json([
                'message' => 'Complaint delete successfuly'
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Complaint not found'
            ], 404);
        }
    }
}
