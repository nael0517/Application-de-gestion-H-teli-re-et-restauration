<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ClientController extends Controller
{
    /**
     * Affiche la liste des clients (clients.index).
     */
    public function index(): View
    {
        $clients = Client::all();

        return view('clients.index', [
            'clients' => $clients,
            // 'header' est nécessaire pour le slot header du layout
            'header' => 'Gestion des Clients',
        ]);
    }

    /**
     * Affiche le formulaire de création de client (clients.create).
     */
    public function create(): View
    {
        return view('clients.create', [
            'header' => 'Ajouter un Nouveau Client',
        ]);
    }

    /**
     * Stocke un nouveau client (clients.store).
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validation des données, vérifiant les unicité
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|string|max:20|unique:clients,telephone',
            'email' => 'nullable|email|max:255',
            'type_piece_identite' => 'required|string|in:CNIE,Passeport,Permis,Autre',
            'numero_piece_identite' => 'required|string|max:50|unique:clients,numero_piece_identite',
            'adresse' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:255',
            'pays' => 'nullable|string|max:255',
        ]);

        // 2. Création du client avec traçabilité
        try {
            DB::transaction(function () use ($validated) {
                Client::create([
                    ...$validated,
                    'created_by' => Auth::id(), 
                ]);
            });
            Session::flash('success', 'Client créé avec succès.');
        } catch (\Exception $e) {
            // Gérer les erreurs de base de données ou autres
            Session::flash('error', 'Erreur lors de la création du client: ' . $e->getMessage());
        }
        
        return redirect()->route('clients.index');
    }

    /**
     * Affiche les détails d'un client spécifique (clients.show).
     */
    public function show(Client $client): View
    {
        // Chargement des réservations et séjours associés pour l'historique
        $client->load('reservations.chambre', 'sejours.chambre');

        return view('clients.show', [
            'client' => $client,
            'header' => "Détails du Client: {$client->nom} {$client->prenom}"
        ]);
    }

    /**
     * Affiche le formulaire d'édition d'un client (clients.edit).
     */
    public function edit(Client $client): View
    {
        return view('clients.edit', [
            'client' => $client,
            'header' => 'Modification du Client'
        ]);
    }

    /**
     * Met à jour un client existant (clients.update).
     */
    public function update(Request $request, Client $client): RedirectResponse
    {
        // 1. Validation des données
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            // Règle d'unicité qui ignore l'enregistrement actuel pour téléphone et pièce d'identité
            'telephone' => ['required', 'string', 'max:20', 
                            Rule::unique('clients', 'telephone')->ignore($client->id)],
            'email' => 'nullable|email|max:255',
            'type_piece_identite' => 'required|string|in:CNIE,Passeport,Permis,Autre',
            'numero_piece_identite' => ['required', 'string', 'max:50', 
                                        Rule::unique('clients', 'numero_piece_identite')->ignore($client->id)],
            'adresse' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:255',
            'pays' => 'nullable|string|max:255',
        ]);

        // 2. Mise à jour de l'enregistrement
        try {
            $client->update($validated);
            Session::flash('success', 'Client mis à jour avec succès.');
        } catch (\Exception $e) {
             Session::flash('error', 'Erreur lors de la mise à jour du client: ' . $e->getMessage());
        }
        
        return redirect()->route('clients.index');
    }

    /**
     * Supprime un client (clients.destroy).
     */
    public function destroy(Client $client): RedirectResponse
    {
        // NOTE: Il est crucial de vérifier si des réservations ou séjours sont actifs
        // pour ce client avant de le supprimer, ou d'utiliser le soft-delete.
        
        try {
            $client->delete();
            Session::flash('success', 'Client supprimé avec succès.');
        } catch (\Exception $e) {
             // Si la suppression échoue (ex: clé étrangère liée à une réservation), informer l'utilisateur.
             Session::flash('error', 'Impossible de supprimer le client. Il est lié à des réservations ou séjours.');
        }
        
        return redirect()->route('clients.index');
    }
}