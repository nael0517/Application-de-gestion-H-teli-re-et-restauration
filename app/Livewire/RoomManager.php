<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Support\Facades\Log;

#[Layout('layouts.app')]
class RoomManager extends Component
{
    use WithPagination;

    // Propriétés pour la liste et la recherche
    public $search = '';

    // Propriétés de CRUD alignées avec la base de données
    public $isModalOpen = false;
    public $isDeleteModalOpen = false; 
    public $roomToDeleteId; 
    public $roomId;
    public $room_number;
    public $room_type_id; // <-- Propriété bindée pour le type de chambre
    public $capacity;
    public $price_per_night;
    public $status = 'Available';
    public $description;

    // Propriétés pour les listes déroulantes
    public $availableRoomTypes; // <-- Variable qui sera utilisée dans la vue
    public $roomStatuses = ['Available', 'Occupied', 'Maintenance'];

    /**
     * Méthode d'initialisation du composant.
     */
    public function mount()
    {
        // Chargement des types de chambres disponibles pour le formulaire
        try {
            $this->availableRoomTypes = RoomType::select('id', 'name')->get();
            // Définir une valeur par défaut pour éviter un état vide si des types existent
            $this->room_type_id = $this->availableRoomTypes->first()->id ?? null;
        } catch (\Exception $e) {
            Log::error("Erreur de chargement des RoomTypes: " . $e->getMessage());
            $this->availableRoomTypes = collect([]);
        }
    }

    /**
     * Règles de validation
     */
    protected function rules()
    {
        return [
            'room_number' => 'required|string|max:10|unique:rooms,room_number,' . $this->roomId,
            'room_type_id' => 'required|exists:room_types,id', 
            'capacity' => 'required|integer|min:1|max:10',
            'price_per_night' => 'required|numeric|min:10',
            'status' => 'required|string|in:' . implode(',', $this->roomStatuses),
            'description' => 'nullable|string|max:500',
        ];
    }
    
    /**
     * Méthode de rendu
     */
    public function render()
    {
        $query = Room::query();

        if ($this->search) {
            $query->where('room_number', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%')
                  ->orWhereHas('type', function ($q) {
                       $q->where('name', 'like', '%' . $this->search . '%');
                   });
        }

        $rooms = $query->with('type')
                       ->orderBy('room_number', 'asc')
                       ->paginate(10);
        
        return view('livewire.room-manager', [
            'rooms' => $rooms,
        ]);
    }

    public function create()
    {
        $this->resetInputFields();
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $room = Room::with('type')->findOrFail($id);
        $this->roomId = $id;
        $this->room_number = $room->room_number;
        $this->room_type_id = $room->room_type_id; 
        $this->capacity = $room->capacity;
        $this->price_per_night = $room->price_per_night;
        $this->status = $room->status;
        $this->description = $room->description;
        $this->isModalOpen = true;
    }

    public function store()
    {
        $this->validate();

        $roomData = [
            'room_number' => $this->room_number,
            'room_type_id' => $this->room_type_id, 
            'capacity' => $this->capacity,
            'price_per_night' => $this->price_per_night,
            'status' => $this->status,
            'description' => $this->description,
        ];

        Room::updateOrCreate(['id' => $this->roomId], $roomData);

        session()->flash('message', 
            $this->roomId ? 'Chambre mise à jour avec succès.' : 'Chambre ajoutée avec succès.'
        );

        $this->closeModal();
    }

    public function openDeleteModal($id)
    {
        $this->roomToDeleteId = $id;
        $this->isDeleteModalOpen = true;
    }

    public function delete()
    {
        if ($this->roomToDeleteId) {
            Room::findOrFail($this->roomToDeleteId)->delete();
            session()->flash('message', 'Chambre supprimée avec succès.');
        }

        $this->closeDeleteModal();
    }

    /**
     * Méthodes utilitaires
     */

    public function resetInputFields()
    {
        $this->roomId = null;
        $this->room_number = '';
        $this->room_type_id = $this->availableRoomTypes->first()->id ?? null;
        $this->capacity = '';
        $this->price_per_night = '';
        $this->status = 'Available';
        $this->description = '';
        $this->resetValidation();
    }
    
    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetInputFields();
    }
    
    public function closeDeleteModal()
    {
        $this->isDeleteModalOpen = false;
        $this->roomToDeleteId = null;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }
}
