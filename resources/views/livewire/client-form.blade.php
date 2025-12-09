<form wire:submit.prevent="save" class="space-y-6">

    {{-- Message de notification de succès/erreur --}}
    @if ($message)
        <div x-data="{ show: true }" 
             x-show="show" 
             x-init="setTimeout(() => show = false, 3000)"
             class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
            {{ $message }}
        </div>
    @endif
    
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

        {{-- Nom --}}
        <div>
            <x-input-label for="nom" :value="__('Nom*')" />
            <x-text-input 
                wire:model.live="nom" 
                id="nom" 
                type="text" 
                class="mt-1 block w-full" 
                required 
                autofocus 
            />
            <x-input-error class="mt-2" :messages="$errors->get('nom')" />
        </div>

        {{-- Prénom --}}
        <div>
            <x-input-label for="prenom" :value="__('Prénom*')" />
            <x-text-input 
                wire:model.live="prenom" 
                id="prenom" 
                type="text" 
                class="mt-1 block w-full" 
                required 
            />
            <x-input-error class="mt-2" :messages="$errors->get('prenom')" />
        </div>
        
        {{-- Téléphone --}}
        <div>
            <x-input-label for="telephone" :value="__('Téléphone*')" />
            <x-text-input 
                wire:model.live="telephone" 
                id="telephone" 
                type="tel" 
                class="mt-1 block w-full" 
                required 
            />
            <x-input-error class="mt-2" :messages="$errors->get('telephone')" />
        </div>
        
        {{-- Email --}}
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input 
                wire:model.live="email" 
                id="email" 
                type="email" 
                class="mt-1 block w-full" 
            />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>
        
        {{-- Type Pièce d'Identité --}}
        <div>
            <x-input-label for="type_piece_identite" :value="__('Type de Pièce d\'Identité*')" />
            <select wire:model.live="type_piece_identite" id="type_piece_identite" required class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full">
                <option value="">Sélectionner...</option>
                <option value="CNIE">CNIE</option>
                <option value="Passeport">Passeport</option>
                <option value="Permis">Permis de Conduire</option>
                <option value="Autre">Autre</option>
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('type_piece_identite')" />
        </div>

        {{-- Numéro Pièce d'Identité --}}
        <div>
            <x-input-label for="numero_piece_identite" :value="__('N° Pièce d\'Identité*')" />
            <x-text-input 
                wire:model.live="numero_piece_identite" 
                id="numero_piece_identite" 
                type="text" 
                class="mt-1 block w-full" 
                required 
            />
            <x-input-error class="mt-2" :messages="$errors->get('numero_piece_identite')" />
        </div>
        
        {{-- Pays --}}
        <div>
            <x-input-label for="pays" :value="__('Pays')" />
            <x-text-input 
                wire:model.live="pays" 
                id="pays" 
                type="text" 
                class="mt-1 block w-full" 
            />
            <x-input-error class="mt-2" :messages="$errors->get('pays')" />
        </div>

        {{-- Ville --}}
        <div>
            <x-input-label for="ville" :value="__('Ville')" />
            <x-text-input 
                wire:model.live="ville" 
                id="ville" 
                type="text" 
                class="mt-1 block w-full" 
            />
            <x-input-error class="mt-2" :messages="$errors->get('ville')" />
        </div>
        
        {{-- Adresse Complète --}}
        <div class="sm:col-span-2">
            <x-input-label for="adresse" :value="__('Adresse Complète')" />
            <textarea wire:model.live="adresse" id="adresse" rows="3" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full"></textarea>
            <x-input-error class="mt-2" :messages="$errors->get('adresse')" />
        </div>

    </div>

    <div class="flex items-center justify-end mt-4">
        <a href="{{ route('clients.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150 mr-4">
            Annuler
        </a>
        <x-primary-button>
            {{ $client ? 'Mettre à jour le Client' : 'Créer le Client' }}
        </x-primary-button>
    </div>
</form>