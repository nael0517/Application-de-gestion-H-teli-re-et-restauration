<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Room;
use App\Models\Reservation;
use Carbon\Carbon;

class RoomStatus extends Component
{
    use WithPagination;

    // Propriétés pour l'interface
    public $search = '';
    public $perPage = 10;
    public $filterType = ''; // Filtrer par type de chambre
    
    // Date de référence pour le statut (par défaut : aujourd'hui)
    public $currentDate; 

    public function mount()
    {
        // Initialise la date du jour
        $this->currentDate = Carbon::today()->toDateString();
    }
    
    /**
     * Mise à jour du composant en cas de changement de la date
     */
    public function updatedCurrentDate()
    {
        // Réinitialise la pagination si la date change
        $this->resetPage();
    }
    
    /**
     * Récupération des données pour l'affichage de la liste
     */
    public function render()
    {
        // Assure que l'utilisateur est autorisé à gérer les chambres
        if (!auth()->check() || !auth()->user()->can('manage-rooms')) {
             // Redirection ou affichage d'une erreur d'autorisation
             abort(403, 'Unauthorized access.');
        }

        $query = Room::orderBy('room_number', 'asc');

        // Filtre par type
        if ($this->filterType) {
            $query->where('type', $this->filterType);
        }

        // Recherche par numéro ou description
        if ($this->search) {
            $search = '%' . $this->search . '%';
            $query->where('room_number', 'like', $search)
                  ->orWhere('description', 'like', $search);
        }
        
        // --- LOGIQUE CRITIQUE DE STATUT ---
        // 1. Déterminer les IDs des chambres OCCUPÉES à la date $this->currentDate
        
        $occupiedRoomIds = Reservation::query()
            // Statuts qui bloquent la chambre (confirmée ou occupée)
            ->whereIn('status', ['confirmed', 'honored']) 
            
            // Le séjour couvre la date actuelle ($this->currentDate)
            ->where('check_in_date', '<=', $this->currentDate)
            ->where('check_out_date', '>', $this->currentDate) // Le départ se fait APRES la date actuelle
            
            ->pluck('room_id') // Ne récupère que les IDs des chambres
            ->unique()
            ->toArray();
        // --- FIN LOGIQUE CRITIQUE DE STATUT ---

        $rooms = $query->paginate($this->perPage);

        // Ajout du statut à chaque chambre pour l'affichage dans la vue
        $rooms->getCollection()->transform(function ($room) use ($occupiedRoomIds) {
            $room->is_occupied = in_array($room->id, $occupiedRoomIds);
            return $room;
        });
        
        // Récupération des types de chambres pour le filtre
        $roomTypes = Room::select('type')->distinct()->pluck('type');

        return view('livewire.room-status', [
            'rooms' => $rooms,
            'roomTypes' => $roomTypes,
        ]);
    }
}
