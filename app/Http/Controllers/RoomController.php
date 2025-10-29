<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Livewire\RoomForm; // Import du composant Livewire

class RoomController extends Controller
{
    /**
     * Affiche la liste des chambres (rooms.index).
     */
    public function index(): View
    {
        // TODO: Remplacer par Livewire RoomList::class plus tard
        $rooms = Room::all(); 

        return view('rooms.index', [
            'rooms' => $rooms,
            'header' => 'Gestion des Chambres',
        ]);
    }

    /**
     * Affiche le formulaire de création (rooms.create).
     * Utilise le composant Livewire RoomForm.
     */
    public function create()
    {
        // Monte le composant Livewire sans lui passer de modèle Room, indiquant le mode création
        return view('rooms.create', [
            'content' => RoomForm::class // Réfère la classe Livewire
        ]);
    }

    /**
     * Stocke une nouvelle chambre (rooms.store).
     * NOTE: Cette méthode devient obsolète avec l'approche Livewire.
     */
    public function store(Request $request): RedirectResponse
    {
        return redirect()->route('rooms.index')->with('success', 'Chambre ajoutée avec succès.');
    }

    /**
     * Affiche le formulaire d'édition (rooms.edit).
     * Utilise le composant Livewire RoomForm.
     */
    public function edit(Room $room)
    {
        // Monte le composant Livewire en lui passant l'objet Room, indiquant le mode édition
        return view('rooms.edit', [
            'content' => RoomForm::class,
            'room' => $room // L'objet Room est passé à la vue
        ]);
    }

    /**
     * Met à jour une chambre existante (rooms.update).
     * NOTE: Cette méthode devient obsolète avec l'approche Livewire.
     */
    public function update(Request $request, Room $room): RedirectResponse
    {
        return redirect()->route('rooms.index')->with('success', 'Chambre mise à jour avec succès.');
    }

    /**
     * Supprime une chambre (rooms.destroy).
     */
    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Chambre supprimée.');
    }
}
