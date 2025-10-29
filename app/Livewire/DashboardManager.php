<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Client;
use App\Models\Room;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardManager extends Component
{
    // Propriétés pour stocker les statistiques
    public $totalClients;
    public $totalRooms;
    public $currentGuests; // Nombre de personnes actuellement enregistrées
    public $todayCheckIns; // Arrivées prévues aujourd'hui
    public $todayCheckOuts; // Départs prévus aujourd'hui
    public $monthlyRevenue; // Revenu total des réservations confirmées/payées
    public $availableRoomsCount; // Nombre de chambres actuellement disponibles

    /**
     * Monte le composant et appelle la méthode de chargement des données.
     */
    public function mount()
    {
        $this->loadStats();
    }
    
    /**
     * Calcule et charge toutes les statistiques nécessaires.
     */
    public function loadStats()
    {
        $today = Carbon::today()->toDateString();
        $tomorrow = Carbon::tomorrow()->toDateString();

        // 1. Statistiques Simples
        $this->totalClients = Client::count();
        $this->totalRooms = Room::count();

        // 2. Clients Actuellement Enregistrés (Statut: Checked In)
        $this->currentGuests = Reservation::where('status', 'Checked In')
                                        ->sum(DB::raw('rooms.capacity'))
                                        ->join('rooms', 'reservations.room_id', '=', 'rooms.id')
                                        ->first()->capacity ?? 0;
        // NOTE: La capacité est stockée dans la table rooms. Pour la somme, il faudrait une jointure complexe ou 
        // une colonne "nombre de personnes" dans la réservation. Pour simplifier, nous compterons le nombre de réservations en "Checked In".
        // Simplification: Comptons le nombre de réservations "Checked In" (une réservation = un groupe/une chambre occupée)
        $this->currentGuests = Reservation::where('status', 'Checked In')->count();


        // 3. Arrivées et Départs d'Aujourd'hui
        $this->todayCheckIns = Reservation::where('status', 'Confirmed')
                                         ->where('check_in_date', $today)
                                         ->count();

        $this->todayCheckOuts = Reservation::whereIn('status', ['Confirmed', 'Checked In'])
                                          ->where('check_out_date', $today)
                                          ->count();

        // 4. Revenus Mensuels (des réservations confirmées, Checked In ou Checked Out ce mois-ci)
        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now()->endOfMonth()->toDateString();
        
        $this->monthlyRevenue = Reservation::whereIn('status', ['Confirmed', 'Checked In', 'Checked Out'])
                                          ->where(function ($query) use ($startOfMonth, $endOfMonth) {
                                              // On considère les revenus pour les réservations actives ou terminées ce mois-ci
                                              $query->whereBetween('check_in_date', [$startOfMonth, $endOfMonth])
                                                    ->orWhereBetween('check_out_date', [$startOfMonth, $endOfMonth]);
                                          })
                                          ->sum('total_price');

        // 5. Chambres Disponibles Aujourd'hui (basé sur la logique de ReservationManager)
        $occupiedRoomIds = Reservation::where('status', '!=', 'Cancelled')
            ->where(function ($query) use ($today, $tomorrow) {
                // Chevauche la période [Aujourd'hui, Demain]
                $query->where('check_in_date', '<', $tomorrow)
                      ->where('check_out_date', '>', $today);
            })
            ->pluck('room_id')
            ->unique();
            
        $this->availableRoomsCount = Room::whereNotIn('id', $occupiedRoomIds)->count();
    }
    
    /**
     * Rendu du composant
     */
    public function render()
    {
        return view('livewire.dashboard-manager');
    }
}
