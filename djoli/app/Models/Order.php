<?php

// app/Models/Order.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    // Définir les champs qui peuvent être assignés en masse
    protected $fillable = [
        'Nom',
        'Téléphone',
        'Montant_Total',
    ];

    // Relation : Une commande a plusieurs éléments de commande
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
