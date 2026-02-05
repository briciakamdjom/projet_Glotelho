<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CreanceResource;
use App\Models\Creance;
use App\Services\CreanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CreanceController extends Controller
{
    protected $creanceService;

    public function __construct(CreanceService $creanceService)
    {
        $this->creanceService = $creanceService;
    }

    public function index(Request $request)
    {
        
        $creances = $this->creanceService->getAllCreances();
        return response()->json($creances);
    }
    

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'montant' => 'required|numeric',
            'date_echeance' => 'required|date',
            'date_premier_paiement' => 'required|date',
            'date_debut' => 'required|date',
            'id_premier_paiement' => 'sometimes|numeric',
            'garantie_id' => 'required|exists:garanties,id',
            'users_id' => 'required|exists:users,id',
            'client_id' => 'required|exists:clients,id',
            'produit_id' => 'required|exists:produits,id',
            'is_complete' => 'sometimes|boolean',
            'nombre_tranche' => 'sometimes|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
           
            $creance = $this->creanceService->createCreance(
                $validator->validated()
                
            );
            return response()->json(new CreanceResource($creance), 201);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function show(Creance $creance)
    {
        try {
           
            $creance = $this->creanceService->getCreanceById($creance->id);
            return response()->json(new CreanceResource($creance));
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function update(Request $request, Creance $creance)
    {
        $validator = Validator::make($request->all(), [
            'montant' => 'sometimes|numeric',
            'date_echeance' => 'sometimes|date',
            'date_premier_paiement' => 'sometimes|date',
            'date_debut' => 'required|date',
            'statut' => 'sometimes|string|in:en cours,payée,retard',
            'id_premier_paiement' => 'sometimes|numeric',
            'is_complete' => 'sometimes|boolean',
            'nombre_tranche' => 'sometimes|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            
            $updatedCreance = $this->creanceService->updateCreance(
                $creance->id,
                $validator->validated()
             
            );
            return response()->json(new CreanceResource($updatedCreance));
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function destroy(Creance $creance)
    {
        try {
           
            $this->creanceService->deleteCreance($creance->id);
            return response()->json(['message' => 'Creance deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }
}