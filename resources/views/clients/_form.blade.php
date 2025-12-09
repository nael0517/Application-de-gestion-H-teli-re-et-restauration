<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

        {{-- Nom --}}
        <div>
            <x-input-label for="nom" :value="__('Nom*')" />
            <x-text-input 
                id="nom" 
                name="nom" 
                type="text" 
                class="mt-1 block w-full" 
                :value="old('nom', $client->nom ?? '')" 
                required 
                autofocus 
            />
            <x-input-error class="mt-2" :messages="$errors->get('nom')" />
        </div>

        {{-- Prénom --}}
        <div>
            <x-input-label for="prenom" :value="__('Prénom*')" />
            <x-text-input 
                id="prenom" 
                name="prenom" 
                type="text" 
                class="mt-1 block w-full" 
                :value="old('prenom', $client->prenom ?? '')" 
                required 
            />
            <x-input-error class="mt-2" :messages="$errors->get('prenom')" />
        </div>
        
        {{-- Téléphone --}}
        <div>
            <x-input-label for="telephone" :value="__('Téléphone*')" />
            <x-text-input 
                id="telephone" 
                name="telephone" 
                type="tel" 
                class="mt-1 block w-full" 
                :value="old('telephone', $client->telephone ?? '')" 
                required 
            />
            <x-input-error class="mt-2" :messages="$errors->get('telephone')" />
        </div>
        
        {{-- Email --}}
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input 
                id="email" 
                name="email" 
                type="email" 
                class="mt-1 block w-full" 
                :value="old('email', $client->email ?? '')" 
            />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>
        
        {{-- Type Pièce d'Identité --}}
        <div>
            <x-input-label for="type_piece_identite" :value="__('Type de Pièce d\'Identité*')" />
            <select id="type_piece_identite" name="type_piece_identite" required class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full">
                @php 
                    $currentType = old('type_piece_identite', $client->type_piece_identite ?? '');
                @endphp
                <option value="" @if(empty($currentType)) selected @endif>Sélectionner...</option>
                <option value="CNIE" @if($currentType === 'CNIE') selected @endif>CNIE</option>
                <option value="Passeport" @if($currentType === 'Passeport') selected @endif>Passeport</option>
                <option value="Permis" @if($currentType === 'Permis') selected @endif>Permis de Conduire</option>
                <option value="Autre" @if($currentType === 'Autre') selected @endif>Autre</option>
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('type_piece_identite')" />
        </div>

        {{-- Numéro Pièce d'Identité --}}
        <div>
            <x-input-label for="numero_piece_identite" :value="__('N° Pièce d\'Identité*')" />
            <x-text-input 
                id="numero_piece_identite" 
                name="numero_piece_identite" 
                type="text" 
                class="mt-1 block w-full" 
                :value="old('numero_piece_identite', $client->numero_piece_identite ?? '')" 
                required 
            />
            <x-input-error class="mt-2" :messages="$errors->get('numero_piece_identite')" />
        </div>
        
        {{-- Pays --}}
        <div>
            <x-input-label for="pays" :value="__('Pays')" />
            <x-text-input 
                id="pays" 
                name="pays" 
                type="text" 
                class="mt-1 block w-full" 
                :value="old('pays', $client->pays ?? 'Madagascar')" 
            />
            <x-input-error class="mt-2" :messages="$errors->get('pays')" />
        </div>

        {{-- Ville --}}
        <div>
            <x-input-label for="ville" :value="__('Ville')" />
            <x-text-input 
                id="ville" 
                name="ville" 
                type="text" 
                class="mt-1 block w-full" 
                :value="old('ville', $client->ville ?? '')" 
            />
            <x-input-error class="mt-2" :messages="$errors->get('ville')" />
        </div>
        
        {{-- Adresse Complète --}}
        <div class="sm:col-span-2">
            <x-input-label for="adresse" :value="__('Adresse Complète')" />
            <textarea id="adresse" name="adresse" rows="3" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full">{{ old('adresse', $client->adresse ?? '') }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('adresse')" />
        </div>

    </div>

    <div class="flex items-center justify-end mt-4">
        <a href="{{ route('clients.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150 mr-4">
            Annuler
        </a>
        <x-primary-button>
            {{ $buttonText }}
        </x-primary-button>
    </div>
</div>