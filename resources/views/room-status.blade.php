<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Statut et Disponibilité des Chambres') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-xl">
                
                <!-- Barre de Contrôle (Date, Recherche & Filtres) -->
                <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0 md:space-x-4 mb-6 p-4 border-b border-gray-200">
                    
                    <!-- Sélecteur de Date -->
                    <div class="w-full md:w-auto flex items-center space-x-2">
                        <label for="currentDate" class="font-medium text-gray-700 whitespace-nowrap">Statut pour le :</label>
                        <input wire:model.live="currentDate" type="date" id="currentDate"
                            class="form-input rounded-lg shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    </div>

                    <!-- Recherche -->
                    <div class="w-full md:w-1/3">
                        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Rechercher N° de chambre ou description..."
                            class="form-input w-full rounded-lg shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    </div>

                    <!-- Filtre par Type -->
                    <div class="w-full md:w-auto">
                        <select wire:model.live="filterType" class="form-select w-full rounded-lg shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            <option value="">Tous les types</option>
                            @foreach ($roomTypes as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Légende des Statuts -->
                <div class="flex flex-wrap gap-4 text-sm font-medium mb-6 px-4">
                    <span class="flex items-center">
                        <span class="inline-block w-4 h-4 rounded-full bg-green-500 mr-2"></span> Disponible
                    </span>
                    <span class="flex items-center">
                        <span class="inline-block w-4 h-4 rounded-full bg-red-500 mr-2"></span> Occupée
                    </span>
                    <span class="flex items-center text-gray-500">
                         (Date sélectionnée: {{ \Carbon\Carbon::parse($currentDate)->locale('fr')->isoFormat('dddd D MMMM YYYY') }})
                    </span>
                </div>
                
                <!-- Liste des Chambres (Grid/Flex pour la réactivité) -->
                @if($rooms->count())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach ($rooms as $room)
                            <!-- Carte de Chambre -->
                            <div class="bg-gray-50 border p-4 rounded-xl shadow-md transition transform hover:scale-[1.01] duration-200 
                                {{ $room->is_occupied ? 'border-red-400' : 'border-green-400' }}">

                                <div class="flex justify-between items-start mb-3">
                                    <!-- Numéro de Chambre -->
                                    <p class="text-3xl font-extrabold 
                                        {{ $room->is_occupied ? 'text-red-600' : 'text-green-600' }}">
                                        N° {{ $room->room_number }}
                                    </p>
                                    
                                    <!-- Statut -->
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                        {{ $room->is_occupied ? 'bg-red-500 text-white' : 'bg-green-100 text-green-800' }}">
                                        {{ $room->is_occupied ? 'OCCUPÉE' : 'DISPONIBLE' }}
                                    </span>
                                </div>
                                
                                <p class="text-sm font-semibold text-gray-700 mb-1">
                                    {{ $room->type }} ({{ $room->capacity }} pers. max)
                                </p>
                                
                                <p class="text-xs text-gray-500 line-clamp-2 mb-3">
                                    {{ Str::limit($room->description ?? 'Pas de description.', 50) }}
                                </p>
                                
                                <div class="flex justify-between items-center pt-2 border-t border-gray-100">
                                    <span class="text-md font-bold text-indigo-700">
                                        {{ number_format($room->price_per_night, 2, ',', ' ') }} $
                                    </span>
                                    <!-- Action (Bouton de réservation rapide à ajouter plus tard) -->
                                    <button class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                                        Détails / Réserver &rarr;
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $rooms->links() }}
                    </div>
                @else
                    <div class="text-center py-10 text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10h16V7M4 7h16M4 7l2 2m14-2l-2 2M6 14h12M6 10h12"></path></svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Pas de chambres trouvées</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Ajustez vos filtres ou la date pour voir plus de résultats.
                        </p>
                    </div>
                @endif
                
            </div>
        </div>
    </div>
</div>
