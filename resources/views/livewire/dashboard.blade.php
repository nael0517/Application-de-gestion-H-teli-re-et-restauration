<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Room;
use App\Models\Reservation;
use App\Models\Client;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class Dashboard extends Component
{
    // Propriété pour les réservations à venir (par défaut 7 jours)
    public $upcomingDays = 7;
    public $today;

    public function mount()
    {
        // Initialiser la date d'aujourd'hui
        $this->today = Carbon::today()->toDateString();
    }

    /**
     * Calcule le taux d'occupation pour aujourd'hui.
     */
    public function getOccupancyRate()
    {
        $totalRooms = Room::count();
        if ($totalRooms === 0) {
            return [
                'rate' => 0,
                'occupied' => 0,
                'total' => 0,
            ];
        }

        // Compter les chambres occupées (réservations confirmées/honorées qui chevauchent aujourd'hui)
        $occupiedRooms = Reservation::whereIn('status', ['confirmed', 'honored'])
            ->where('check_in_date', '<=', $this->today)
            ->where('check_out_date', '>', $this->today)
            ->distinct('room_id')
            ->count('room_id');

        $rate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100) : 0;

        return [
            'rate' => $rate,
            'occupied' => $occupiedRooms,
            'total' => $totalRooms,
        ];
    }

    /**
     * Récupère les arrivées et départs pour les prochains jours.
     */
    public function getUpcomingBookings()
    {
        $endDate = Carbon::today()->addDays($this->upcomingDays)->toDateString();

        // Prochaines arrivées (Check-in = aujourd'hui à J+N)
        $arrivals = Reservation::with('client', 'room')
            ->whereIn('status', ['confirmed', 'pending'])
            ->whereBetween('check_in_date', [$this->today, $endDate])
            ->orderBy('check_in_date', 'asc')
            ->get();

        // Prochains départs (Check-out > Aujourd'hui et Check-out <= J+N)
        $departures = Reservation::with('client', 'room')
            ->whereIn('status', ['confirmed', 'honored'])
            ->whereBetween('check_out_date', [Carbon::today()->addDay()->toDateString(), $endDate]) // Départs à partir de demain
            ->orderBy('check_out_date', 'asc')
            ->get();
        
        // Gérer les départs d'aujourd'hui spécifiquement (check_out_date = today+1)
        $todayDepartures = Reservation::with('client', 'room')
            ->whereIn('status', ['confirmed', 'honored'])
            ->where('check_out_date', Carbon::today()->addDay()->toDateString())
            ->get();


        return [
            'arrivals' => $arrivals,
            'departures' => $departures,
            'todayDepartures' => $todayDepartures,
        ];
    }
    
    /**
     * Compte les totaux pour les cartes de données
     */
    public function getCounts()
    {
        return [
            'total_reservations' => Reservation::count(),
            'confirmed_reservations' => Reservation::where('status', 'confirmed')->count(),
            'total_clients' => Client::count(),
            'total_rooms' => Room::count(),
            'pending_reservations' => Reservation::where('status', 'pending')->count(),
            'total_users' => User::count(),
        ];
    }

    public function render()
    {
        return view('livewire.dashboard', [
            'occupancyData' => $this->getOccupancyRate(),
            'bookingData' => $this->getUpcomingBookings(),
            'counts' => $this->getCounts(),
        ]);
    }
}
