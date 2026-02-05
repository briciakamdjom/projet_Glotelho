<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProduitResource;
use App\Models\Produit;
use App\Services\ProduitService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProduitController extends Controller
{
    protected $produitService;

    public function __construct(ProduitService $produitService)
    {
        $this->produitService = $produitService;
    }

    public function index()
    {
        try {
            $produits = $this->produitService->getAllProduit();
            return ProduitResource::collection($produits);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prix' => 'nullable|string',
            'marque_id' => 'required|integer|exists:marques,id',
            'type_id' => 'required|integer|exists:types,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $produit = $this->produitService->createProduit($validator->validated());
            return new ProduitResource($produit);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function show(Produit $produit)
    {

        try {
      
            $produit = $this->produitService->getProduitById($produit->id);
            return new ProduitResource($produit);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }

    public function update(Request $request, Produit $produit)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'sometimes|string|max:255',
            'prix' => 'nullable|string',
            'marque_id' => 'sometimes|integer|exists:marques,id',
            'type_id' => 'sometimes|integer|exists:types,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            
            $updatedProduit = $this->produitService->updateProduit(
                $produit->id,
                $validator->validated(),
              
            );
            return new ProduitResource($updatedProduit);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function destroy(Produit $produit)
    {
        try {
           
            $this->produitService->deleteProduit($produit->id);
            return response()->json(['message' => 'Product deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }
}
