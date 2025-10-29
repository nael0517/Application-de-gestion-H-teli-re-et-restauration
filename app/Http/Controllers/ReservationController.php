<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ReservationController extends Controller
{
    /**
     * Affiche la liste des réservations (reservations.index).
     */
    public function index(): View
    {
        // Récupère toutes les réservations. Plus tard, nous ajouterons la pagination et le tri.
        $reservations = Reservation::with(['room', 'client', 'user'])->get();

        return view('reservations.index', [
            'reservations' => $reservations,
            'header' => 'Gestion des Réservations',
        ]);
    }

    /**
     * Affiche le formulaire de création de réservation (reservations.create).
     */
    public function create(): View
    {
        // Logique pour afficher le formulaire
        return view('reservations.create');
    }

    /**
     * Stocke une nouvelle réservation (reservations.store).
     */
    public function store(Request $request): RedirectResponse
    {
        // Logique de validation et de stockage
        return redirect()->route('reservations.index')->with('success', 'Réservation créée avec succès.');
    }

    /**
     * Affiche les détails d'une réservation spécifique (reservations.show).
     */
    public function show(Reservation $reservation): View
    {
        // Logique pour afficher les détails
        return view('reservations.show', compact('reservation'));
    }

    /**
     * Affiche le formulaire d'édition d'une réservation (reservations.edit).
     */
    public function edit(Reservation $reservation): View
    {
        // Logique pour afficher le formulaire d'édition
        return view('reservations.edit', compact('reservation'));
    }

    /**
     * Met à jour une réservation existante (reservations.update).
     */
    public function update(Request $request, Reservation $reservation): RedirectResponse
    {
        // Logique de validation et de mise à jour
        return redirect()->route('reservations.index')->with('success', 'Réservation mise à jour avec succès.');
    }

    /**
     * Supprime une réservation (reservations.destroy).
     */
    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->delete();
        return redirect()->route('reservations.index')->with('success', 'Réservation supprimée avec succès.');
    }
}
