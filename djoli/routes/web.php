<?php

// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController; // Importez le contrôleur

// --- 1. Route de base (peut être laissée pour l'instant)
Route::get('/', function () {
    // Comme nous allons utiliser React, cette route ne servira qu'à afficher le front-end
    return view('welcome');
});

// --- 2. Routes API de Gestion des Commandes ---
// Nous utilisons le préfixe 'api/orders' pour qu'elles ressemblent à des routes API standard

Route::prefix('api/orders')->group(function () {
    // Lister toutes les commandes
    Route::get('/', [OrderController::class, 'index']);

    // Créer une nouvelle commande
    Route::post('/', [OrderController::class, 'store']);

    // Afficher les détails d'une commande
    Route::get('/{id}', [OrderController::class, 'show']);

    // Modifier une commande (Bonus)
    Route::put('/{id}', [OrderController::class, 'update']);
    // Route::patch('/{id}', [OrderController::class, 'update']); // PATCH est souvent utilisé aussi

    // Supprimer une commande (Bonus)
    Route::delete('/{id}', [OrderController::class, 'destroy']);
});
