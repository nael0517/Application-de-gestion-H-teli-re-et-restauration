<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $header }} : {{ $client->nom }} {{ $client->prenom }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
                
                <form method="POST" action="{{ route('clients.update', $client) }}">
                    @csrf
                    @method('PUT')
                    
                    {{-- Passe l'objet client au formulaire partiel pour pré-remplissage --}}
                    @include('clients._form', ['buttonText' => 'Mettre à jour le Client', 'client' => $client])
                </form>

            </div>
        </div>
    </div>
</x-app-layout>