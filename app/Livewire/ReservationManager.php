<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Reservation;
use App\Models\User; 
use App\Models\Room; // <-- IMPORTATION DE ROOM
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ReservationManager extends Component
{
    use WithPagination;
    use AuthorizesRequests;

    // --- PROPRIÉTÉS DU FORMULAIRE ET DES MODALES ---
    public $client_id = ''; 
    public $room_id = null;
    public $check_in_date = null;
    public $check_out_date = null;
    public $status = 'Pending'; // Valeur par défaut
    public $reservationId = null;
    public $isModalOpen = false;
    public $isDeleteModalOpen = false;
    public $reservationToDeleteId = null; 
    public $search = '';

    // Propriétés pour la création d'un nouveau client
    public $first_name, $last_name, $email, $phone;
    
    // Propriété ajoutée pour le type de chambre sélectionné dans le formulaire
    public $room_type = ''; 
    
    // Liste des chambres disponibles (calculée)
    public $availableRooms = [];
    // ---------------------------------------------------------------------

    // Types de chambres statiques (À ADAPTER SELON VOTRE CONFIGURATION)
    const ROOM_TYPES = [
        'Single', 
        'Double', 
        'Suite',
        'Executive'
    ];


    protected $queryString = ['search' => ['except' => '']];
    protected $paginationTheme = 'bootstrap';

    protected function rules()
    {
        $rules = [
            'client_id' => 'nullable|integer|exists:users,id',
            'first_name' => $this->client_id ? 'nullable' : 'required|string|max:255',
            'last_name' => $this->client_id ? 'nullable' : 'required|string|max:255',
            'email' => $this->client_id ? 'nullable' : 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            
            // room_type n'a pas besoin de validation forte car il est juste un filtre
            'room_type' => 'nullable|string', 
            
            // room_id est requis car il est l'ID de la chambre finale
            'room_id' => 'required|integer|exists:rooms,id', 
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'status' => 'required|string|in:Pending,Confirmed,Canceled',
        ];
        
        if ($this->reservationId) {
             $rules['email'] = 'nullable|email|unique:users,email,'. $this->client_id;
             $rules['first_name'] = 'nullable|string|max:255';
             $rules['last_name'] = 'nullable|string|max:255';
        }

        return $rules;
    }
    
    // Hook Livewire pour exécuter du code à chaque mise à jour de ces propriétés
    public function updated($propertyName)
    {
        if (in_array($propertyName, ['check_in_date', 'check_out_date', 'room_type'])) {
            $this->findAvailableRooms();
        }
    }
    
    // Nouvelle méthode pour trouver les chambres disponibles
    public function findAvailableRooms()
    {
        // Réinitialise room_id pour forcer la sélection
        $this->room_id = null; 
        $this->availableRooms = [];

        if (empty($this->check_in_date) || empty($this->check_out_date)) {
            return;
        }

        // 1. Trouver les IDs des chambres indisponibles dans la période
        $bookedRoomIds = Reservation::where(function ($query) {
            $query->where('check_in_date', '<', $this->check_out_date)
                  ->where('check_out_date', '>', $this->check_in_date);
        })
        // Exclure la réservation en cours d'édition pour ne pas la considérer comme un conflit
        ->when($this->reservationId, function ($query) {
            $query->where('id', '!=', $this->reservationId);
        })
        ->where('status', '!=', 'Canceled')
        ->pluck('room_id');

        // 2. Trouver les chambres disponibles qui ne sont pas dans la liste 'bookedRoomIds'
        $query = Room::whereNotIn('id', $bookedRoomIds);

        // 3. Filtrer par type si un type est sélectionné
        if (!empty($this->room_type)) {
            $query->where('type', $this->room_type);
        }

        $this->availableRooms = $query->get();
        
        // Si aucune chambre disponible, on ajoute une erreur à room_id pour l'interface
        if ($this->availableRooms->isEmpty()) {
             $this->addError('room_id', 'Aucune chambre de ce type n\'est disponible pour ces dates.');
        } else {
             $this->removeError('room_id');
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }
    
    public function create()
    {
        // Réinitialise la liste des chambres disponibles
        $this->availableRooms = []; 
        $this->room_type = '';
        $this->reset([
            'client_id', 'room_id', 'check_in_date', 'check_out_date', 'status', 'reservationId', 
            'first_name', 'last_name', 'email', 'phone'
        ]);
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $reservation = Reservation::findOrFail($id);
        
        $this->reservationId = $reservation->id;
        $this->client_id = $reservation->user_id; 
        $this->room_id = $reservation->room_id;
        $this->check_in_date = $reservation->check_in_date;
        $this->check_out_date = $reservation->check_out_date;
        $this->status = $reservation->status;
        
        // Initialise room_type et la liste des chambres disponibles pour l'édition
        $this->room_type = $reservation->room->type ?? ''; 
        $this->findAvailableRooms(); 

        $this->reset(['first_name', 'last_name', 'email', 'phone']);

        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetValidation();
        $this->reset([
            'client_id', 'room_id', 'check_in_date', 'check_out_date', 'status', 'reservationId', 
            'first_name', 'last_name', 'email', 'phone', 'room_type'
        ]);
        $this->availableRooms = [];
    }
    
    public function openDeleteModal($id)
    {
        $this->reservationToDeleteId = $id;
        $this->isDeleteModalOpen = true;
    }

    public function closeDeleteModal()
    {
        $this->isDeleteModalOpen = false;
        $this->reservationToDeleteId = null;
    }


    public function store()
    {
        // On valide d'abord pour s'assurer que room_id est rempli
        $this->validate();

        $clientUserId = $this->client_id;
        
        // Gérer la création d'un nouveau client
        if (empty($this->client_id)) {
            $newUser = User::create([
                'name' => $this->first_name . ' ' . $this->last_name,
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'password' => Hash::make(Str::random(10)), 
                'role' => 'client', 
                'phone' => $this->phone,
            ]);
            $clientUserId = $newUser->id;
        }

        // Création ou Mise à jour de la réservation
        Reservation::updateOrCreate(
            ['id' => $this->reservationId],
            [
                'user_id' => $clientUserId, 
                'room_id' => $this->room_id,
                'check_in_date' => $this->check_in_date,
                'check_out_date' => $this->check_out_date,
                'status' => $this->status,
            ]
        );

        session()->flash('message', 
            $this->reservationId ? 'Réservation mise à jour avec succès.' : 'Réservation créée avec succès.'
        );
        $this->closeModal();
    }
    
    public function delete()
    {
        if ($this->reservationToDeleteId) {
            Reservation::destroy($this->reservationToDeleteId);
            session()->flash('message', 'Réservation supprimée avec succès.');
        }
        $this->closeDeleteModal();
    }


    // --------------------------------------------------------
    // MÉTHODE DE RENDU (Types de Chambre ajoutés)
    // --------------------------------------------------------

    public function render()
    {
        $this->authorize('access-staff-area');

        $clients = User::orderBy('name')->get();
        
        // >>> CORRECTION DE L'ERREUR Undefined variable $roomTypes <<<
        $roomTypes = self::ROOM_TYPES;


        $query = Reservation::query();

        if ($this->search) {
            $query->where('status', 'like', '%' . $this->search . '%')
                  ->orWhere('check_in_date', 'like', '%' . $this->search . '%');
        }

        $reservations = $query->orderBy('check_in_date', 'desc')->paginate(10);

        return view('livewire.reservation-manager', [
            'reservations' => $reservations,
            'clients' => $clients,
            'roomTypes' => $roomTypes, // <-- La variable $roomTypes est maintenant passée à la vue !
        ])->layout('layouts.app', ['header' => 'Gestion des Réservations']);
    }
}
