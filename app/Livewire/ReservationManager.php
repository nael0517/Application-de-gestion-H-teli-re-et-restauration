<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

use App\Models\Reservation;
use App\Models\User;
use App\Models\Room;
use App\Models\RoomType;

class ReservationManager extends Component
{
    use WithPagination;
    use AuthorizesRequests;

    public $client_id = '';
    public $room_id = null;
    public $check_in_date = null;
    public $check_out_date = null;
    public $status = 'Pending';
    public $reservationId = null;
    public $isModalOpen = false;
    public $isDeleteModalOpen = false;
    public $reservationToDeleteId = null;
    public $search = '';

    public $first_name;
    public $last_name;
    public $email;
    public $phone;

    // Peut contenir id (room_type_id) ou nom (ex: 'Famillial')
    public $room_type = '';

    public $availableRooms;

    const ROOM_TYPES = ['Single','Double','Suite','Executive','Famillial'];

    protected $queryString = ['search' => ['except' => '']];
    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $this->availableRooms = collect();
    }

    protected function rules()
    {
        $rules = [
            'client_id' => 'nullable|integer|exists:users,id',
            'first_name' => $this->client_id ? 'nullable' : 'required|string|max:255',
            'last_name' => $this->client_id ? 'nullable' : 'required|string|max:255',
            'email' => $this->client_id ? 'nullable' : 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'room_type' => 'nullable',
            'room_id' => 'required|integer|exists:rooms,id',
            'check_in_date' => 'nullable|date|after_or_equal:today',
            'check_out_date' => 'nullable|date|after:check_in_date',
            'status' => 'required|string|in:Pending,Confirmed,Canceled',
        ];

        if ($this->reservationId) {
            $rules['email'] = 'nullable|email|unique:users,email,' . ($this->client_id ?? 'NULL');
        }

        return $rules;
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['check_in_date', 'check_out_date', 'room_type'])) {
            $this->findAvailableRooms();
        }
    }

    public function findAvailableRooms()
    {
        $this->resetErrorBag('room_id');
        $this->room_id = null;
        $this->availableRooms = collect();

        $query = Room::with('type');

        if (!empty($this->room_type)) {
            if (is_numeric($this->room_type)) {
                $query->where('room_type_id', $this->room_type);
            } else {
                $query->whereHas('type', function ($q) {
                    $q->where('name', $this->room_type);
                });
            }
        }

        if (!empty($this->check_in_date) && !empty($this->check_out_date)) {
            try {
                $start = Carbon::parse($this->check_in_date)->startOfDay()->toDateString();
                $end   = Carbon::parse($this->check_out_date)->endOfDay()->toDateString();
            } catch (\Exception $e) {
                $start = null;
                $end = null;
            }

            if ($start && $end) {
                $bookedRoomIds = Reservation::where('status', '!=', 'Canceled')
                    ->where(function ($q) use ($start, $end) {
                        $q->whereBetween('check_in_date', [$start, $end])
                          ->orWhereBetween('check_out_date', [$start, $end])
                          ->orWhere(function ($q2) use ($start, $end) {
                              $q2->where('check_in_date', '<=', $start)
                                 ->where('check_out_date', '>=', $end);
                          });
                    })
                    ->when($this->reservationId, fn($q) => $q->where('id', '!=', $this->reservationId))
                    ->pluck('room_id')
                    ->toArray();

                if (!empty($bookedRoomIds)) {
                    $query->whereNotIn('id', $bookedRoomIds);
                }
            }
        }

        $rooms = $query->get();

        if ($this->reservationId) {
            $current = Reservation::find($this->reservationId);
            if ($current && $current->room_id && !$rooms->contains('id', $current->room_id)) {
                $currentRoom = Room::find($current->room_id);
                if ($currentRoom) {
                    $rooms->push($currentRoom);
                }
            }
        }

        $this->availableRooms = $rooms;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->availableRooms = collect();
        $this->room_type = '';
        $this->reset([
            'client_id', 'room_id', 'check_in_date', 'check_out_date', 'status', 'reservationId',
            'first_name', 'last_name', 'email', 'phone'
        ]);
        $this->resetValidation();

        $this->findAvailableRooms();
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $reservation = Reservation::with('room.type', 'client')->findOrFail($id);

        $this->reservationId = $reservation->id;
        $this->client_id = $reservation->client_id ?? '';
        $this->room_id = $reservation->room_id;
        $this->check_in_date = $reservation->check_in_date;
        $this->check_out_date = $reservation->check_out_date;
        $this->status = $reservation->status;

        $this->room_type = $reservation->room?->room_type_id ?? '';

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
        $this->availableRooms = collect();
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
        $this->validate();

        $clientUserId = $this->client_id;

        if (empty($this->client_id)) {
            $newUser = User::create([
                'name' => trim(($this->first_name ?? '') . ' ' . ($this->last_name ?? '')),
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'password' => Hash::make(Str::random(10)),
                'role' => 'client',
                'phone' => $this->phone,
            ]);
            $clientUserId = $newUser->id;
        }

        Reservation::updateOrCreate(
            ['id' => $this->reservationId],
            [
                'client_id' => $clientUserId,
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

    public function render()
    {
        $this->authorize('access-staff-area');

        $clients = User::orderBy('name')->get();
        $roomTypes = class_exists(RoomType::class) ? RoomType::orderBy('name')->pluck('name')->toArray() : self::ROOM_TYPES;

        $query = Reservation::with(['client', 'room.type']);

        if ($this->search) {
            $query->where('status', 'like', '%' . $this->search . '%')
                  ->orWhere('check_in_date', 'like', '%' . $this->search . '%');
        }

        $reservations = $query->orderBy('check_in_date', 'desc')->paginate(10);

        return view('livewire.reservation-manager', [
            'reservations' => $reservations,
            'clients' => $clients,
            'roomTypes' => $roomTypes,
        ])->layout('layouts.app', ['header' => 'Gestion des Réservations']);
    }
}
