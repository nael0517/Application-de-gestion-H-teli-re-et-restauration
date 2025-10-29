<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ClientController extends Controller
{
    /**
     * Affiche la liste des clients (clients.index).
     */
    public function index(): View
    {
        // Récupère tous les clients. Nous pourrions ajouter la pagination plus tard.
        $clients = Client::all();

        return view('clients.index', [
            'clients' => $clients,
            'header' => 'Gestion des Clients',
        ]);
    }

    /**
     * Affiche le formulaire de création de client (clients.create).
     */
    public function create(): View
    {
        // Logique pour afficher le formulaire
        return view('clients.create');
    }

    /**
     * Stocke un nouveau client (clients.store).
     */
    public function store(Request $request): RedirectResponse
    {
        // Logique de validation et de stockage
        return redirect()->route('clients.index')->with('success', 'Client créé avec succès.');
    }

    /**
     * Affiche les détails d'un client spécifique (clients.show).
     */
    public function show(Client $client): View
    {
        // Logique pour afficher les détails
        return view('clients.show', compact('client'));
    }

    /**
     * Affiche le formulaire d'édition d'un client (clients.edit).
     */
    public function edit(Client $client): View
    {
        // Logique pour afficher le formulaire d'édition
        return view('clients.edit', compact('client'));
    }

    /**
     * Met à jour un client existant (clients.update).
     */
    public function update(Request $request, Client $client): RedirectResponse
    {
        // Logique de validation et de mise à jour
        return redirect()->route('clients.index')->with('success', 'Client mis à jour avec succès.');
    }

    /**
     * Supprime un client (clients.destroy).
     */
    public function destroy(Client $client): RedirectResponse
    {
        $client->delete();
        return redirect()->route('clients.index')->with('success', 'Client supprimé avec succès.');
    }
}
