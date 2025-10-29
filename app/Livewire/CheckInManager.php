<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Reservation;
use App\Models\Stay;
use Carbon\Carbon;

class CheckInManager extends Component
{
    use WithPagination;

    // Propriétés de l'interface
    public $search = '';
    public $perPage = 10;
    
    // Définition du préfixe de pagination pour éviter les conflits
    protected $paginationTheme = 'tailwind';
    
    /**
     * Exécuté lorsque le champ de recherche est mis à jour
     */
    public function updatedSearch()
    {
        $this->resetPage();
    }

    /**
     * Exécute l'action de Check-In.
     * Met à jour le statut de la réservation et crée l'enregistrement Stay.
     */
    public function checkIn(Reservation $reservation)
    {
        // 1. Vérification des permissions
        if (!auth()->user() || !in_array(auth()->user()->role, ['manager', 'receptionist'])) {
            session()->flash('error', 'Vous n\'avez pas l\'autorisation d\'effectuer cette action.');
            return;
        }

        // 2. Vérification de l'état actuel
        if ($reservation->status !== 'confirmed') {
            session()->flash('error', "Le check-in ne peut être effectué que sur une réservation confirmée. Statut actuel: {$reservation->status}.");
            return;
        }
        
        // 3. Transformation : Création du Séjour (Stay)
        try {
            // Créer l'enregistrement de séjour réel
            Stay::create([
                'reservation_id' => $reservation->id,
                'actual_check_in' => Carbon::now(), // L'heure et la date réelles du Check-In
                // actual_check_out reste null tant que le client n'a pas fait de check-out
                // total_bill reste null jusqu'au check-out final
            ]);

            // 4. Mettre à jour le statut de la Réservation à 'honored'
            $reservation->update(['status' => 'honored']);

            session()->flash('message', "Check-in de la chambre {$reservation->room->room_number} pour {$reservation->client->last_name} effectué avec succès. Le séjour est actif.");
            
        } catch (\Exception $e) {
            session()->flash('error', 'Erreur lors de la création du séjour. Veuillez vérifier les logs.');
            \Log::error("Check-In error: " . $e->getMessage());
        }
    }

    /**
     * Récupération des réservations prêtes pour le Check-In.
     * Cela inclut toutes les réservations 'confirmed' dont la date d'arrivée est aujourd'hui ou dans le passé.
     */
    public function getReadyReservations()
    {
        $today = Carbon::today()->toDateString();
        
        $query = Reservation::where('status', 'confirmed')
            ->where('check_in_date', '<=', $today) // Aujourd'hui ou en retard
            ->with(['client', 'room'])
            ->orderBy('check_in_date', 'asc');

        // Recherche par client, chambre ou date
        if ($this->search) {
            $search = '%' . $this->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('check_in_date', 'like', $search)
                  // Recherche dans les relations
                  ->orWhereHas('client', function ($q) use ($search) {
                      $q->where('last_name', 'like', $search)
                        ->orWhere('first_name', 'like', $search);
                  })
                  ->orWhereHas('room', function ($q) use ($search) {
                      $q->where('room_number', 'like', $search);
                  });
            });
        }
        
        return $query->paginate($this->perPage);
    }

    /**
     * Rendu de la vue associée.
     */
    public function render()
    {
        return view('livewire.check-in-manager', [
            'reservations' => $this->getReadyReservations(),
        ]);
    }
}
