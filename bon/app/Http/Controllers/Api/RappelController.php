<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RappelResource;
use App\Models\Rappel;
use App\Services\RappelService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RappelController extends Controller
{
    protected $rappelService;

    public function __construct(RappelService $rappelService)
    {
        $this->rappelService = $rappelService;
    }

    public function index(): JsonResponse
    {
        try {
            $rappels = $this->rappelService->getAllRappels();
            return response()->json(RappelResource::collection($rappels));
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'creance_id' => 'required|exists:creances,id',
            'date_rappel' => 'required|date',
            'contenu' => 'required|string',
            'type' => 'required|string|in:email,sms,téléphone',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $rappel = $this->rappelService->createRappel($validator->validated());
            return response()->json(new RappelResource($rappel), 201);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function show(Rappel $rappel): JsonResponse
    {
        try {
            $rappel = $this->rappelService->getRappelById($rappel->id);
            return response()->json(new RappelResource($rappel));
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }

    public function update(Request $request, Rappel $rappel): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'creance_id' => 'sometimes|exists:creances,id|integer',
            'date_rappel' => 'sometimes|date',
            'statut' => 'sometimes|string|in:planifié,envoyé,annulé',
            'contenu' => 'sometimes|string',
            'type' => 'sometimes|string|in:email,sms,téléphone',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $updatedRappel = $this->rappelService->updateRappel(
                $rappel->id,
                $validator->validated(),
               
            );
            return response()->json(new RappelResource($updatedRappel));
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function destroy(Rappel $rappel): JsonResponse
    {
        try {
            $this->rappelService->deleteRappel($rappel->id);
            return response()->json(['message' => 'Reminder deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }
}
