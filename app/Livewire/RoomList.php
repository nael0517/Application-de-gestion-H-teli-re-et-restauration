<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Room;
use Livewire\Attributes\On; // Import pour les écouteurs d'événements

class RoomList extends Component
{
    // Propriété pour stocker la liste des chambres
    public $rooms;

    /**
     * Monté au chargement du composant.
     */
    public function mount()
    {
        // Chargement initial des données
        $this->loadRooms();
    }
    
    /**
     * Fonction utilitaire pour charger les chambres.
     */
    protected function loadRooms()
    {
        // Récupère toutes les chambres, triées par numéro de chambre
        $this->rooms = Room::orderBy('room_number')->get();
    }

    /**
     * Méthode pour supprimer une chambre.
     */
    public function deleteRoom($roomId)
    {
        try {
            $room = Room::findOrFail($roomId);
            $roomNumber = $room->room_number;
            $room->delete();
            
            // Recharger la liste des chambres après suppression
            $this->loadRooms();
            
            // Envoyer un message flash à la session
            session()->flash('success', "La chambre N°{$roomNumber} a été supprimée avec succès.");
            
        } catch (\Exception $e) {
            session()->flash('error', "Erreur lors de la suppression de la chambre.");
        }
    }

    /**
     * Rendu du composant.
     */
    public function render()
    {
        return view('livewire.room-list');
    }
}
