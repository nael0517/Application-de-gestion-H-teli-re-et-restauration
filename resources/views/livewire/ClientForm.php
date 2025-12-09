<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Client;
use Illuminate\Validation\Rule;

class ClientForm extends Component
{
    // Propriétés du modèle
    public $clientId;
    public $nom = '';
    public $prenom = '';
    public $telephone = '';
    public $numero_piece_identite = '';
    public $email = '';
    public $adresse = '';

    // Définition de la propriété pour l'objet client initial
    public $client; 

    // Règles de validation
    protected function rules()
    {
        return [
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'telephone' => 'required|string|max:20',
            'numero_piece_identite' => [
                'required', 
                'string', 
                'max:50',
                // S'assurer que le numéro de pièce est unique, sauf pour le client actuel en mode édition
                Rule::unique('clients', 'numero_piece_identite')->ignore($this->clientId),
            ],
            'email' => 'nullable|email|max:100',
            'adresse' => 'nullable|string|max:255',
        ];
    }
    
    /**
     * S'exécute au moment de l'initialisation du composant.
     * La propriété $client est reçue via le parent (ClientManager).
     */
    public function mount(Client $client = null)
    {
        if ($client && $client->exists) {
            $this->clientId = $client->id;
            $this->nom = $client->nom;
            $this->prenom = $client->prenom;
            $this->telephone = $client->telephone;
            $this->numero_piece_identite = $client->numero_piece_identite;
            $this->email = $client->email;
            $this->adresse = $client->adresse;
        }
    }

    /**
     * Sauvegarde ou met à jour le client.
     */
    public function save()
    {
        $this->validate();

        $data = [
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'telephone' => $this->telephone,
            'numero_piece_identite' => $this->numero_piece_identite,
            'email' => $this->email,
            'adresse' => $this->adresse,
        ];

        if ($this->clientId) {
            // Mode édition
            Client::find($this->clientId)->update($data);
        } else {
            // Mode création
            Client::create($data);
        }

        // Émet un événement pour informer le composant parent de la sauvegarde
        $this->dispatch('client-saved');
    }

    public function render()
    {
        return view('livewire.client-form');
    }
}