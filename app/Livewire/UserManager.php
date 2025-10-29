<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User; 
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Rule;
use Livewire\WithPagination;

class UserManager extends Component
{
    use WithPagination;
    
    // Définition des rôles (CLEF => NOM AFFICHE)
    public $roles = [
        'client' => 'Client',
        'receptionist' => 'Réceptionniste',
        'admin' => 'Administrateur',
        'manager' => 'Manager' // Assurez-vous d'inclure tous les rôles possibles
    ];
    
    // Propriétés du formulaire
    #[Rule('required|min:3')]
    public $name = '';
    
    #[Rule('required|email|unique:users,email')] 
    public $email = '';
    
    #[Rule('required|min:6')]
    public $password = '';
    
    #[Rule('required|in:client,receptionist,admin,manager')]
    public $role = 'client'; 
    
    // État des modales
    public $isModalOpen = false;
    public $userId = null;
    public $isDeleting = false;
    public $userToDeleteId = null; 

    public function create()
    {
        $this->reset(['name', 'email', 'password', 'role', 'userId']);
        $this->role = 'client'; 
        $this->isModalOpen = true;
        $this->resetErrorBag();
        $this->resetValidation();
    }
    
    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min:3',
            // La règle unique est ignorée pour l'utilisateur actuel lors de l'édition
            'email' => 'required|email|unique:users,email,' . $this->userId, 
            'role' => 'required|in:client,receptionist,admin,manager',
        ];

        if (!$this->userId) {
            $rules['password'] = 'required|min:6';
        } else if ($this->password) {
            $rules['password'] = 'nullable|min:6';
        }
        
        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        if ($this->userId) {
            User::find($this->userId)->update($data);
        } else {
            User::create($data);
        }
        
        $this->closeModal();
        session()->flash('message', $this->userId ? 'Utilisateur mis à jour avec succès.' : 'Utilisateur créé avec succès.');
    }

    public function confirmUserDeletion($userId)
    {
        if (auth()->id() == $userId) {
            session()->flash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
            return;
        }

        $this->userToDeleteId = $userId;
        $this->isDeleting = true;
    }

    public function cancelUserDeletion()
    {
        $this->userToDeleteId = null;
        $this->isDeleting = false;
    }

    public function deleteUser()
    {
        if ($this->userToDeleteId) {
            try {
                User::find($this->userToDeleteId)->delete();
                $this->cancelUserDeletion();
                $this->resetPage(); 
                session()->flash('message', 'Utilisateur supprimé avec succès.');

            } catch (\Exception $e) {
                session()->flash('error', 'Erreur lors de la suppression de l\'utilisateur.');
            }
        }
    }
    
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->userId = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->password = ''; 
        $this->isModalOpen = true;
        $this->resetErrorBag();
    }

    // MISE A JOUR ICI : Passage explicite de $roles
    public function render()
    {
        $users = User::where('id', '!=', auth()->id() ?? 0) 
                     ->latest()
                     ->paginate(10); 

        return view('livewire.user-manager', [
            'users' => $users,
            'roles' => $this->roles, // EXPLICITE
        ])->layout('layouts.app');
    }
}
