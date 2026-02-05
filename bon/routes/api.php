<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\CreanceController;
use App\Http\Controllers\Api\DebtController;
use App\Http\Controllers\Api\GarantieController;
use App\Http\Controllers\Api\PaiementController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProduitController;
use App\Http\Controllers\Api\RappelController;
use App\Http\Controllers\Api\RapportController;
use App\Http\Controllers\Api\RecouvrementController;
use App\Http\Controllers\Api\TrancheController;
use App\Http\Controllers\Api\MarqueController;
use App\Http\Controllers\Api\TypeController;
use Illuminate\Support\Facades\Route;


// Routes publiques (non protégées) pour l'authentification
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées par l'authentification Sanctum
Route::middleware('auth:sanctum')->group(function () {
    // Routes pour la gestion de l'utilisateur authentifié
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Routes de ressources API pour les différentes entités
    Route::apiResource('clients', ClientController::class);
    Route::apiResource('produit', ProduitController::class);
    Route::put('produit/{id}', [ProduitController::class, 'update']);
    Route::apiResource('creance', CreanceController::class);
    Route::apiResource('rapport', RapportController::class);
    Route::apiResource('garantie', GarantieController::class);
    Route::apiResource('type', TypeController::class);
    Route::apiResource('marque', MarqueController::class);
    // Route::apiResource('rappel', RappelController::class);
    Route::apiResource('paiement', PaiementController::class);
    Route::apiResource('tranche', TrancheController::class);
    Route::apiResource('recouvrement', RecouvrementController::class);
    Route::prefix('rappels')->group(function (){
        Route::post('/', [RappelController::class, 'store']);
        Route::get('/', [RappelController::class,'index']);
        Route::put('/{id}', [RappelController::class,'update']);
        Route::delete('/{id}', [RappelController::class,'destroy']);
    });
 
});