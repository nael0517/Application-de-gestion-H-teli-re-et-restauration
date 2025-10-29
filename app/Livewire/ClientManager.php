<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ClientManager extends Component
{
    use WithPagination, AuthorizesRequests;

    // --- Propriétés de l'état ---
    public $name, $email, $password, $role = 'client';
    public $clientId = null;
    public $isModalOpen = false; // Modal Création/Édition
    public $search = '';

    // Propriétés de la suppression
    public $isDeleteModalOpen = false; // Modal Suppression
    public $clientToDeleteId = null;

    // --- Méthodes du Cycle de Vie ---

    // Réinitialise la pagination après une recherche
    public function updatedSearch()
    {
        $this->resetPage();
    }

    // --- Méthodes d'Ouverture/Fermeture des Modals ---

    /**
     * Ouvre le modal pour la création d'un client.
     */
    public function create()
    {
        $this->resetInput();
        $this->isModalOpen = true;
        $this->isDeleteModalOpen = false; // S'assurer que l'autre modal est fermé
        $this->resetErrorBag();
    }

    /**
     * Ouvre le modal pour l'édition d'un client existant.
     */
    public function edit($id)
    {
        $this->resetErrorBag();
        
        $this->clientId = $id;
        $client = User::findOrFail($id);
        $this->name = $client->name;
        $this->email = $client->email;
        $this->role = $client->role;
        $this->password = ''; // Ne jamais pré-remplir le mot de passe
        $this->isModalOpen = true;
        $this->isDeleteModalOpen = false;
    }

    /**
     * Ferme le modal d'ajout/édition.
     */
    public function closeClientModal()
    {
        $this->isModalOpen = false;
        $this->resetInput();
        $this->resetErrorBag();
    }

    /**
     * Ouvre le modal de confirmation de suppression.
     */
    public function openDeleteModal($id)
    {
        $this->clientToDeleteId = $id;
        $this->isModalOpen = false; // S'assurer que l'autre modal est fermé
        $this->isDeleteModalOpen = true;
    }

    /**
     * Ferme le modal de confirmation de suppression.
     */
    public function closeDeleteModal()
    {
        $this->isDeleteModalOpen = false;
        $this->clientToDeleteId = null;
    }

    // --- Méthodes de Gestion des Données ---

    /**
     * Réinitialise les champs du formulaire.
     */
    private function resetInput()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->role = 'client';
        $this->clientId = null;
    }

    /**
     * Enregistre ou met à jour un client.
     */
    public function store()
    {
        // Règles de validation (email doit être unique sauf pour le client actuel)
        $rules = [
            'name' => 'required|min:3',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($this->clientId),
            ],
            'role' => 'required|in:client,manager',
        ];

        // Le mot de passe est requis uniquement lors de la création ou si l'utilisateur le modifie
        if (!$this->clientId || ($this->clientId && !empty($this->password))) {
            $rules['password'] = 'required|min:6';
        }

        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
        ];

        // Hacher le mot de passe seulement s'il est fourni (création ou mise à jour)
        if (!empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        $user = User::updateOrCreate(['id' => $this->clientId], $data);
        
        session()->flash('message',
            $this->clientId ? 'Client mis à jour avec succès.' : 'Client créé avec succès.');

        $this->closeClientModal();
    }

    /**
     * Supprime un client après confirmation.
     */
    public function delete()
    {
        if ($this->clientToDeleteId) {
            $client = User::findOrFail($this->clientToDeleteId);

            $client->delete();
            session()->flash('message', 'Client supprimé avec succès.');
        }
        $this->closeDeleteModal();
    }

    // --- Rendu du Composant ---

    public function render()
    {
        $query = User::where('role', 'client')
            ->orderBy('name');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        $clients = $query->paginate(10);

        return view('livewire.client-manager', [
            'clients' => $clients,
        ])
        ->layout('layouts.app');
    }
}
