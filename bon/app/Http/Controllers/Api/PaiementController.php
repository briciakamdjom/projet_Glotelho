<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaiementResource;
use App\Models\Paiement;
use App\Services\PaiementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaiementController extends Controller
{
    protected $paiementService;

    public function __construct(PaiementService $paiementService)
    {
        $this->paiementService = $paiementService;
    }

    public function index()
    {
        try {
            $paiements = $this->paiementService->getAllPaiement(auth()->user());
            return PaiementResource::collection($paiements);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'montant_paye' => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
            'methode_paiement' => 'required|string',
            'user_id' => 'required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $paiement = $this->paiementService->createPaiement($validator->validated(), auth()->user());
            return new PaiementResource($paiement);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function show(Paiement $paiement)
    {
        try {
            $paiement = $this->paiementService->getPaiementById($paiement->id, auth()->id());
            return new PaiementResource($paiement);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }

    public function update(Request $request, Paiement $paiement)
    {
        $validator = Validator::make($request->all(), [
            'montant_paye' => 'sometimes|numeric|min:0',
            'date_paiement' => 'sometimes|date',
            'methode_paiement' => 'sometimes|string',
            'user_id' => 'required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $updatedPaiement = $this->paiementService->updatePaiement(
                $paiement->id,
                $validator->validated(),
                auth()->id()
            );
            return new PaiementResource($updatedPaiement);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function destroy(Paiement $paiement)
    {
        try {
            $this->paiementService->deletePaiement($paiement->id, auth()->id());
            return response()->json(['message' => 'Payment deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }
}
