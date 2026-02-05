<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TypeController extends Controller
{
    /**
     * Affiche une liste de la ressource.
     * GET /api/types
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        
        $types = Type::all();

       
        return response()->json($types);
    }

    /**
     * Stocke un nouveau type créé dans la base de données.
     * POST /api/types
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
          
            $validatedData = $request->validate([
            
                'nom' => 'required|string|max:255|unique:types,nom',
               
                'description' => 'nullable|string|max:500', 
            ]);

         
            $type = Type::create($validatedData);

           
            return response()->json($type, 201);

        } catch (ValidationException $e) {
            
            return response()->json([
                'message' => 'Erreur de validation des données.',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Affiche le type spécifié.
     * GET /api/types/{id}
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(string $id)
    {
       
        $type = Type::find($id);

        if (!$type) {
            
            return response()->json(['message' => 'Type non trouvé.'], 404);
        }

       
        return response()->json($type);
    }

    /**
     * Met à jour le type spécifié dans la base de données.
     * PUT/PATCH /api/types/{id}
     * @param \Illuminate\Http\Request $request
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, string $id)
    {
        $type = Type::find($id);

        if (!$type) {
            return response()->json(['message' => 'Type non trouvé.'], 404);
        }

        try {
            
            $validatedData = $request->validate([
               
                'nom' => 'required|string|max:255|unique:types,nom,' . $type->id,
               
                'description' => 'nullable|string|max:500', 
            ]);

           
            $type->update($validatedData);

            
            return response()->json($type);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erreur de validation des données.',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Supprime le type spécifié de la base de données.
     * DELETE /api/types/{id}
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(string $id)
    {
        $type = Type::find($id);

        if (!$type) {
            return response()->json(['message' => 'Type non trouvé.'], 404);
        }

        
        $type->delete();

      
        return response()->json(null, 204);
    }
}
