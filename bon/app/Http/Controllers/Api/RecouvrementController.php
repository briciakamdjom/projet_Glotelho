<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RecouvrementResource;
use App\Models\Recouvrement;
use App\Services\RecouvrementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RecouvrementController extends Controller
{
    protected $recouvrementService;

    public function __construct(RecouvrementService $recouvrementService)
    {
        $this->recouvrementService = $recouvrementService;
    }

    public function index()
    {
        try {
            $recouvrements = $this->recouvrementService->getAllRecouvrement(auth()->user());
            return RecouvrementResource::collection($recouvrements);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'creance_id' => 'required|exists:creances,id',
            'paiement_id' => 'required|exists:paiements,id',
            'tranche_id' => 'required|exists:tranches,id',
            'date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $recouvrement = $this->recouvrementService->createRecouvrement(
                $validator->validated(),
                auth()->user()
            );
            return new RecouvrementResource($recouvrement);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function show(Recouvrement $recouvrement)
    {
        try {
            $recouvrement = $this->recouvrementService->getRecouvrementById($recouvrement->id, auth()->id());
            return new RecouvrementResource($recouvrement);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }

    public function update(Request $request, Recouvrement $recouvrement)
    {
        $validator = Validator::make($request->all(), [
            'creance_id' => 'sometimes|exists:creances,id',
            'paiement_id' => 'sometimes|exists:paiements,id',
            'tranche_id' => 'sometimes|exists:tranches,id',
            'date' => 'sometimes|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $updatedRecouvrement = $this->recouvrementService->updateRecouvrement(
                $recouvrement->id,
                $validator->validated(),
                auth()->id()
            );
            return new RecouvrementResource($updatedRecouvrement);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function destroy(Recouvrement $recouvrement)
    {
        try {
            $this->recouvrementService->deleteRecouvrement($recouvrement->id, auth()->id());
            return response()->json(['message' => 'Recovery deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }
}
