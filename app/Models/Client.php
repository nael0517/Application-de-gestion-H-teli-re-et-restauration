<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        // Clé étrangère vers l'utilisateur (Admin) qui a créé le client
        'user_id', 
        
        // Informations du client
        'first_name',
        'last_name',
        'email',
        'phone',
    ];

    /**
     * Relation vers l'utilisateur (Admin) qui gère ce client.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation vers les réservations faites par ce client.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
