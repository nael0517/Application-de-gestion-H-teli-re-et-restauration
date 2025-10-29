<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être massivement assignés.
     * C'est une bonne pratique de lister les colonnes que vous insérez.
     */
    protected $fillable = [
        'room_id',
        'client_id',
        'check_in_date',
        'check_out_date',
        'total_price',
        'status',
    ];

    /**
     * Relation vers la Chambre (Room).
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Relation vers le Client.
     */
    public function client(): BelongsTo
    {
        // Supposons que vous ayez également un modèle Client
        return $this->belongsTo(Client::class);
    }
}
