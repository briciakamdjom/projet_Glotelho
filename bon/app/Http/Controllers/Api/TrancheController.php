<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TrancheResource;
use App\Models\Tranche;
use App\Services\TrancheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TrancheController extends Controller
{
    protected $trancheService;

    public function __construct(TrancheService $trancheService)
    {
        $this->trancheService = $trancheService;
    }
    
    public function index()
    {
        try {
            $tranches = $this->trancheService->getAllTranche(auth()->user());
            return TrancheResource::collection($tranches);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'creance_id' => 'required|exists:creances,id',
            'somme' => 'required|numeric|min:0',
            'date_echeance' => 'required|date',
            'client_id' => 'required|exists:clients,id',
            'numero_tranche' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $tranche = $this->trancheService->createTranche(
                $validator->validated(),
                auth()->user()
            );
            return new TrancheResource($tranche);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function show(Tranche $tranche)
    {
        try {
            $tranche = $this->trancheService->getTrancheById($tranche->id, auth()->id());
            return new TrancheResource($tranche);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }

    public function update(Request $request, Tranche $tranche)
    {
        $validator = Validator::make($request->all(), [
            'creance_id' => 'sometimes|exists:creances,id',
            'somme' => 'sometimes|numeric|min:0',
            'date_echeance' => 'sometimes|date',
            'client_id' => 'sometimes|exists:clients,id',
            'numero_tranche' => 'sometimes|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $updatedTranche = $this->trancheService->updateTranche(
                $tranche->id,
                $validator->validated(),
                auth()->id()
            );
            return new TrancheResource($updatedTranche);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function destroy(Tranche $tranche)
    {
        try {
            $this->trancheService->deleteTranche($tranche->id, auth()->id());
            return response()->json(['message' => 'Tranche deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }
}
