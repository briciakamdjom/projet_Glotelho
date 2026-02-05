<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\ClientResource;
use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use App\Services\ClientService;
use Illuminate\Support\Facades\Validator;

class ClientController extends Controller
{
    protected $clientService;

    public function __construct(ClientService $clientService)
    {
        $this->clientService = $clientService;
    }

    public function index(Request $request)
    {
        $clients = $request->user()->clients()->with('creances')->get();
        return ClientResource::collection($clients);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'contact' => 'nullable|string|max:255',
            'score' => 'nullable|integer',
        ]);

        try {
            $client = $this->clientService->createClient($validatedData, $request->user());
            return new ClientResource($client);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function show(Client $client)
    {
        try {
            if ($client->user_id !== auth()->id()) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
            
            $client->load('creances');
            return new ClientResource($client);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }

    public function update(Request $request, Client $client)
    {
        if ($client->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validatedData = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'contact' => 'nullable|string|max:255',
            'score' => 'nullable|integer',
        ]);

        try {
            $updatedClient = $this->clientService->updateClient(
                $client->id,
                $validatedData,
                auth()->id()
            );
            return new ClientResource($updatedClient);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function destroy(Client $client)
    {
        try {
            if ($client->user_id !== auth()->id()) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            $this->clientService->deleteClient($client->id, auth()->id());
            return response()->json(['message' => 'Client deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }
}