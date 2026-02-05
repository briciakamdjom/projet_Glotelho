<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RapportResource;
use App\Models\Rapport;
use App\Services\RapportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RapportController extends Controller
{
    protected $rapportService;

    public function __construct(RapportService $rapportService)
    {
        $this->rapportService = $rapportService;
    }

    public function index()
    {
        try {
            $rapports = $this->rapportService->getAllRapports();
            return RapportResource::collection($rapports);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'score' => 'required|string|max:255',
            'montant_impaye' => 'required|numeric|min:0',
            'nombre_paiement_retard' => 'required|integer|min:0',
            'date_dernier_paiement' => 'required|date',
            'client_id' => 'required|integer|exists:clients,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $rapport = $this->rapportService->createRapport($validator->validated());
            return new RapportResource($rapport);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function show(Rapport $rapport)
    {
        try {
            $rapport = $this->rapportService->getRapportById($rapport->id);
            return new RapportResource($rapport);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }

    public function update(Request $request, Rapport $rapport)
    {
        $validator = Validator::make($request->all(), [
            'score' => 'sometimes|string|max:255',
            'montant_impaye' => 'sometimes|numeric|min:0',
            'nombre_paiement_retard' => 'sometimes|integer|min:0',
            'date_dernier_paiement' => 'sometimes|date',
            'client_id' => 'sometimes|integer|exists:clients,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $updatedRapport = $this->rapportService->updateRapport(
                $rapport->id,
                $validator->validated(),
              
            );
            return new RapportResource($updatedRapport);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function destroy(Rapport $rapport)
    {
        try {
            $this->rapportService->deleteRapport($rapport->id);
            return response()->json(['message' => 'Report deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

}
