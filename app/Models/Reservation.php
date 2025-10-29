<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; // <-- C'est l'importation manquante !
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

// Assurez-vous d'avoir les imports pour Client et Room si ce n'est pas déjà le cas

class Reservation extends Model
{
    use HasFactory;
    
    // Définition des champs qui peuvent être assignés en masse (Mass Assignment)
    protected $fillable = [
        'client_id',
        'room_id',
        'check_in_date',
        'check_out_date',
        'status', // e.g., 'pending', 'confirmed', 'cancelled'
        'total_price',
    ];

    // Les types de données pour les conversions automatiques
    protected $casts = [
        'check_in_date' => 'date',
        'check_out_date' => 'date',
        'total_price' => 'float',
    ];
    
    // --- RELATIONS ELOQUENT ---

    /**
     * Récupère le client associé à cette réservation.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Récupère la chambre réservée.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Récupère le séjour associé à cette réservation (s'il existe et a commencé).
     */
    public function stay(): HasOne
    {
        // Supposons que la table 'stays' ait une clé étrangère 'reservation_id'
        return $this->hasOne(Stay::class);
    }
}
