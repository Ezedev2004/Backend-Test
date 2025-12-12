<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class OrderItem extends Model
{
    use HasFactory;

    // Définir les champs qui peuvent être assignés en masse
    protected $fillable = [
        'order_id',
        'produit_id_djoli',
        'Nom_du_produit',
        'Quantité',
        'Prix_unitaire',
    ];

    // Relation : Un élément de commande appartient à une commande
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
