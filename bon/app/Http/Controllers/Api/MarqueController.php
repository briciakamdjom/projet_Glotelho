<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MarqueResource;
use App\Models\Marque;
use App\Services\MarqueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MarqueController extends Controller
{
    protected $marqueService;

    public function __construct(MarqueService $marqueService)
    {
        $this->marqueService = $marqueService;
    }

    public function index(): JsonResponse
    {
        try {
            $marques = $this->marqueService->getAllMarques();
            return response()->json(MarqueResource::collection($marques));
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'type_id' => 'required|integer|exists:types,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $marque = $this->marqueService->createMarque($validator->validated(),);
            return response()->json(new MarqueResource($marque), 201);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function show(Marque $marque): JsonResponse
    {
        try {
            $marque = $this->marqueService->getMarqueById($marque->id);
            return response()->json(new MarqueResource($marque));
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }

    public function update(Request $request, Marque $marque): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'type_id' => 'required|integer|exists:types,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $updatedMarque = $this->marqueService->updateMarque(
                $marque->id,
                $validator->validated(),
               
            );
            return response()->json(new MarqueResource($updatedMarque));
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function destroy(Marque $marque): JsonResponse
    {
        try {
            $this->marqueService->deleteMarque($marque->id);
            return response()->json(['message' => 'Brand deleted successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }
}