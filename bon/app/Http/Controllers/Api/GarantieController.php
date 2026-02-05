<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Garantie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\GarantieResource;
use App\Services\GarantieService;

class GarantieController extends Controller
{
    protected $garantieService;

    public function __construct(GarantieService $garantieService)
    {
        $this->garantieService = $garantieService;
    }

    public function index(Request $request)
    {
        $garanties = $this->garantieService->getAllGaranties();
        return GarantieResource::collection($garanties);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|string|max:255',
            'montant' => 'required|numeric',
            'temps_de_validite' => 'required|string|max:255',
            'statut' => 'nullable|string|max:255',
            'client_id' => 'required|exists:clients,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $garantie = $this->garantieService->createGarantie(
                $validator->validated(),
                $request->user()
            );
            return response()->json(new GarantieResource($garantie), 201);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function show(Garantie $garantie)
    {
        try {
            $garantie = $this->garantieService->getGarantieById($garantie->id);
            return new GarantieResource($garantie);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function update(Request $request, Garantie $garantie)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'sometimes|required|string|max:255',
            'montant' => 'sometimes|required|numeric',
            'temps_de_validite' => 'sometimes|required|string|max:255',
            'statut' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $updatedGarantie = $this->garantieService->updateGarantie(
                $garantie->id,
                $validator->validated(),
                auth()->id()
            );
            return new GarantieResource($updatedGarantie);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function destroy(Garantie $garantie)
    {
        try {
            $this->garantieService->deleteGarantie($garantie->id);
            return response()->json(['message' => 'Garantie deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }
}