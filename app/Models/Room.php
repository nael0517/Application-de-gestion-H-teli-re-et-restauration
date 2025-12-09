<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_number',
        'room_type_id',
        'description',
        'price_per_night',
        'status',
        'type', // si vous avez ajouté la colonne 'type' via migration corrective
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(RoomType::class, 'room_type_id');
    }

    public function getTypeNameAttribute()
    {
        return $this->type?->name ?? $this->attributes['type'] ?? null;
    }

    public function getDisplayPriceAttribute()
    {
        return $this->price_per_night ?? $this->attributes['price_per_night'] ?? null;
    }
}
