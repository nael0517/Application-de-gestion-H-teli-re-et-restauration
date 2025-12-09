<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class RoomManager extends Component
{
    use WithPagination;

    // Propriétés du modèle et du formulaire
    public $roomId;
    public $room_number;
    public $room_type_id;
    public $price_per_night;
    public $description;
    public $status = 'Available';

    // États des modales
    public $isModalOpen = false;
    public $isDeleteModalOpen = false;

    // Recherche et statuts
    public $search = '';
    public $roomStatuses = ['Available', 'Occupied', 'Maintenance'];

    // Types disponibles
    public $availableRoomTypes = [];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->availableRoomTypes = RoomType::all();
    }

    protected function rules()
    {
        $roomNumberRule = Rule::unique('rooms', 'room_number');
        if ($this->roomId) {
            $roomNumberRule->ignore($this->roomId);
        }

        return [
            'room_number'     => ['required', 'string', 'max:255', $roomNumberRule],
            'room_type_id'    => 'required|exists:room_types,id',
            'price_per_night' => 'required|numeric|min:0',
            'status'          => ['required', Rule::in($this->roomStatuses)],
            'description'     => 'nullable|string|max:500',
        ];
    }

    public function create()
    {
        $this->resetValidation();
        $this->reset(['roomId', 'room_number', 'room_type_id', 'price_per_night', 'description']);
        $this->status = 'Available';
        $this->isModalOpen = true;
    }

    public function store()
    {
        $this->validate();

        $data = [
            'room_number'     => $this->room_number,
            'room_type_id'    => $this->room_type_id,
            'price_per_night' => $this->price_per_night,
            'description'     => $this->description, // présent et nullable
            'status'          => $this->status,
        ];

        if ($this->roomId) {
            Room::find($this->roomId)->update($data);
            session()->flash('success_message', 'Chambre mise à jour avec succès.');
        } else {
            Room::create($data);
            session()->flash('success_message', 'Chambre ajoutée avec succès.');
        }

        $this->closeModal();
    }

    public function edit($id)
    {
        $room = Room::findOrFail($id);
        $this->roomId          = $id;
        $this->room_number     = $room->room_number;
        $this->room_type_id    = $room->room_type_id;
        $this->price_per_night = $room->price_per_night;
        $this->description     = $room->description;
        $this->status          = $room->status;

        $this->resetValidation();
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetValidation();
    }

    public function openDeleteModal($id)
    {
        $this->roomId = $id;
        $this->isDeleteModalOpen = true;
    }

    public function closeDeleteModal()
    {
        $this->isDeleteModalOpen = false;
        $this->roomId = null;
    }

    public function delete()
    {
        if ($this->roomId) {
            Room::find($this->roomId)->delete();
            session()->flash('success_message', 'Chambre supprimée avec succès.');
        }
        $this->closeDeleteModal();
    }

    public function render()
    {
        $query = Room::query()->with('type');

        if ($this->search) {
            $query->where('room_number', 'like', '%' . $this->search . '%')
                  ->orWhereHas('type', function ($q) {
                      $q->where('name', 'like', '%' . $this->search . '%');
                  })
                  ->orWhere('description', 'like', '%' . $this->search . '%');
        }

        $rooms = $query->paginate(10);

        return view('livewire.room-manager', [
            'rooms' => $rooms,
        ]);
    }
}
