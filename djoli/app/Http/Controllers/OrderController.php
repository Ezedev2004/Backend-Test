<?php

// app/Http/Controllers/OrderController.php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Lister toutes les commandes (avec les produits associés)
    public function index()
    {
        // Nous utilisons 'with('items')' pour charger les produits en même temps (Eager Loading)
        $orders = Order::with('items')->get();
        return response()->json($orders);
    }

    // Afficher les détails d'une commande
    public function show(string $id)
    {
        $order = Order::with('items')->findOrFail($id);
        return response()->json($order);
    }

    public function store(Request $request)
{
    // 1. Validation de base : Utiliser les noms de champs du FRONTEND (camelCase)
    $request->validate([
        'client_name' => 'required|string|max:255', // CHANGÉ
        'client_phone' => 'nullable|string|max:20',  // CHANGÉ
        'items' => 'required|array|min:1',
        
        // Validation des articles :
        'items.*.product_id_djoli' => 'required|string', // CHANGÉ
        'items.*.product_name' => 'required|string',     // CHANGÉ
        'items.*.quantity' => 'required|integer|min:1',  // CHANGÉ
        'items.*.unit_price' => 'required|numeric|min:0',// CHANGÉ
    ]);

    try {
        $order = DB::transaction(function () use ($request) {
            $totalAmount = 0;

            // 2. Création de la commande principale : Utiliser les champs du FRONTEND
            $order = Order::create([
                // Mappage des champs reçus (client_name) vers les colonnes de la DB (Nom)
                'Nom' => $request->client_name,      // CHANGÉ
                'Téléphone' => $request->client_phone, // CHANGÉ
                'Montant_Total' => 0, // Initialisation
            ]);

            $orderItems = [];
            foreach ($request->items as $itemData) {
                $itemPrice = $itemData['unit_price'] * $itemData['quantity']; // CHANGÉ
                $totalAmount += $itemPrice;

                // 3. Préparation des éléments de commande : Utiliser les champs du FRONTEND
                $orderItems[] = new \App\Models\OrderItem([
                    // Mappage des champs reçus (product_id_djoli) vers les colonnes de la DB
                    'produit_id_djoli' => $itemData['product_id_djoli'], // CHANGÉ
                    'Nom_du_produit' => $itemData['product_name'],       // CHANGÉ
                    'Quantité' => $itemData['quantity'],                 // CHANGÉ
                    'Prix_unitaire' => $itemData['unit_price'],          // CHANGÉ
                ]);
            }

            // 4. Enregistrement et mise à jour
            $order->items()->saveMany($orderItems);
            $order->update(['Montant_Total' => $totalAmount]);

            return $order;
        });

        // 5. Charger les items pour la réponse, utile pour le frontend
        return response()->json($order->load('items'), 201);

    } catch (\Exception $e) {
        // ... (votre gestion d'erreur)
        return response()->json(['message' => 'Erreur lors de la création de la commande.', 'error' => $e->getMessage()], 500);
    }
}
    // Mettre à jour une commande existante
public function update(Request $request, string $id)
{
    // 1. Validation (réutilisation de la validation de store)
    $request->validate([
        'Nom' => 'required|string|max:255',
        'Téléphone' => 'nullable|string|max:20',
        'items' => 'required|array|min:1',
        'items.*.produit_id_djoli' => 'required|string',
        'items.*.Nom_du_produit' => 'required|string',
        'items.*.Quantité' => 'required|integer|min:1',
        'items.*.Prix_unitaire' => 'required|numeric|min:0',
    ]);

    // 2. Trouver la commande
    $order = Order::findOrFail($id);

    try {
        $order = DB::transaction(function () use ($request, $order) {
            $totalAmount = 0;

            // 3. Mise à jour des informations de base
            $order->update([
                'Nom' => $request->Nom,
                'Téléphone' => $request->Téléphone,
            ]);

            // 4. Suppression des anciens éléments de commande
            // Nous allons tout supprimer et recréer, c'est l'approche la plus simple et sûre (débutant friendly)
            $order->items()->delete();

            $orderItems = [];
            foreach ($request->items as $itemData) {
                $itemPrice = $itemData['Prix_unitaire'] * $itemData['Quantité'];
                $totalAmount += $itemPrice;

                // 5. Préparation des nouveaux éléments
                $orderItems[] = new \App\Models\OrderItem([
                    'produit_id_djoli' => $itemData['produit_id_djoli'],
                    'Nom_du_produit' => $itemData['Nom_du_produit'],
                    'Quantité' => $itemData['Quantité'],
                    'Prix_unitaire' => $itemData['Prix_unitaire'],
                ]);
            }

            // 6. Enregistrement des nouveaux éléments
            $order->items()->saveMany($orderItems);

            // 7. Mise à jour du montant total final
            $order->update(['Montant_Total' => $totalAmount]);

            return $order;
        });

        return response()->json($order->load('items'), 200); // 200 OK

    } catch (\Exception $e) {
        return response()->json(['message' => 'Erreur lors de la modification de la commande.', 'error' => $e->getMessage()], 500);
    }
}
public function destroy(string $id)
{
    $order = Order::findOrFail($id);

    try {
        $order->delete();
        return response()->json(null, 204); // 204 No Content (succès sans retour)
    } catch (\Exception $e) {
        return response()->json(['message' => 'Erreur lors de la suppression de la commande.', 'error' => $e->getMessage()], 500);
    }
}
}
