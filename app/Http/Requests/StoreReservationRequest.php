<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Reservation;
use Illuminate\Validation\Validator;

class StoreReservationRequest extends FormRequest
{
    /**
     * Détermine si l'utilisateur est autorisé à faire cette requête.
     */
    public function authorize(): bool
    {
        // On vérifie que l'utilisateur est bien connecté et a les permissions nécessaires
        return auth()->check() && auth()->user()->role !== 'guest'; 
    }

    /**
     * Obtenir les règles de validation qui s'appliquent à la requête.
     * Les règles de base sont ici, la logique de disponibilité est dans after().
     */
    public function rules(): array
    {
        return [
            'client_id' => ['required', 'exists:clients,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'check_in_date' => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'num_guests' => ['required', 'integer', 'min:1'],
            'total_price' => ['required', 'numeric', 'min:0'],
        ];
    }
    
    /**
     * Configure le validateur. Ceci est ESSENTIEL pour la vérification de disponibilité.
     * Cette méthode ajoute une logique de validation après les règles de base.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                // Si la validation de base échoue, on arrête.
                if ($validator->fails()) {
                    return;
                }

                $roomId = $this->input('room_id');
                $checkIn = $this->input('check_in_date');
                $checkOut = $this->input('check_out_date');
                
                // Requête pour trouver toutes les réservations CONFIRMÉES ou EN ATTENTE 
                // qui chevauchent la période demandée pour cette chambre.
                $overlappingReservations = Reservation::where('room_id', $roomId)
                    // La réservation ne doit pas être annulée ou déjà honorée (devenue séjour)
                    ->whereNotIn('status', ['cancelled', 'honored']) 
                    
                    // Vérification de chevauchement (méthode standard)
                    ->where(function ($query) use ($checkIn, $checkOut) {
                        $query->where(function ($q) use ($checkIn, $checkOut) {
                            // Cas 1: La nouvelle réservation commence pendant une réservation existante
                            $q->where('check_in_date', '<', $checkOut)
                              ->where('check_out_date', '>', $checkIn);
                        });
                    })
                    ->count();

                // Si des chevauchements sont trouvés, on ajoute une erreur de validation.
                if ($overlappingReservations > 0) {
                    $validator->errors()->add(
                        'room_id',
                        'Cette chambre est déjà réservée ou en attente pour les dates spécifiées.'
                    );
                }
            }
        ];
    }
    
    /**
     * Messages d'erreur personnalisés.
     */
    public function messages(): array
    {
        return [
            'check_in_date.after_or_equal' => 'La date d\'arrivée doit être aujourd\'hui ou ultérieure.',
            'check_out_date.after' => 'La date de départ doit être postérieure à la date d\'arrivée.',
            'room_id.required' => 'Veuillez sélectionner une chambre.',
        ];
    }
}
