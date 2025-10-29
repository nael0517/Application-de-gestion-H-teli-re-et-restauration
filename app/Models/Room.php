<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Room extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être massivement assignés.
     * C'est essentiel pour que updateOrCreate() fonctionne.
     * Nous incluons 'room_type_id' pour corriger l'erreur de la clé étrangère manquante.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'room_number',
        'room_type_id', // <-- Ligne cruciale pour le correctif
        'description',
        'capacity',
        'price_per_night',
        'status',
    ];

    /**
     * Définit la relation de type "appartenir à" (BelongsTo) avec le modèle RoomType.
     * Cette fonction permet d'accéder au type d'une chambre (ex: $room->type).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function type(): BelongsTo
    {
        // Utilise 'room_type_id' comme clé étrangère par défaut
        return $this->belongsTo(RoomType::class, 'room_type_id');
    }
}
