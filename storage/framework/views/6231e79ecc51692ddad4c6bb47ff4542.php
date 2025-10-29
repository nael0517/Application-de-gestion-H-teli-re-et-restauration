<div>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e(__('Gestion des Réservations & Séjours')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Notifications (Flash Messages) -->
            <!--[if BLOCK]><![endif]--><?php if(session()->has('message')): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline"><?php echo e(session('message')); ?></span>
                </div>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            <?php if(session()->has('error')): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline"><?php echo e(session('error')); ?></span>
                </div>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

            <!-- Barre de Contrôle (Recherche, Filtre, Création) -->
            <div class="flex flex-col md:flex-row justify-between items-center bg-white p-6 rounded-lg shadow-lg mb-6">
                <!-- Recherche -->
                <div class="w-full md:w-1/3 mb-4 md:mb-0">
                    <input wire:model.live="search" type="text" placeholder="Rechercher (ID, Nom, Téléphone)"
                           class="form-input w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                </div>

                <!-- Filtre Statut -->
                <div class="w-full md:w-1/4 mb-4 md:mb-0 md:ml-4">
                    <select wire:model.live="filterStatus" class="form-select w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <option value="all">Tous les Statuts</option>
                        <option value="pending">En attente (Pending)</option>
                        <option value="confirmed">Confirmée</option>
                        <option value="honored">Séjour en cours/Passé (Honorée)</option>
                        <option value="cancelled">Annulée</option>
                    </select>
                </div>

                <!-- Bouton Création -->
                <button wire:click="create()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-150 ease-in-out w-full md:w-auto md:ml-4">
                    <svg class="w-5 h-5 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Nouvelle Réservation
                </button>
            </div>

            <!-- Liste des Réservations (Tableau) -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Chambre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Arrivée / Départ</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <?php echo e($reservation->id); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo e($reservation->client->first_name); ?> <?php echo e($reservation->client->last_name); ?> <br>
                                        <span class="text-xs text-gray-400"><?php echo e($reservation->client->phone); ?></span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <!--[if BLOCK]><![endif]--><?php if($reservation->room): ?>
                                            Chambre N° <?php echo e($reservation->room->name); ?> (<?php echo e($reservation->room->type); ?>)
                                        <?php else: ?>
                                            <span class="text-red-500">Non assignée</span>
                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo e($reservation->check_in_date->format('d/m/Y')); ?> <br>
                                        <?php echo e($reservation->check_out_date->format('d/m/Y')); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <?php
                                            $badgeClass = [
                                                'pending' => 'bg-yellow-100 text-yellow-800',
                                                'confirmed' => 'bg-blue-100 text-blue-800',
                                                'honored' => 'bg-green-100 text-green-800',
                                                'cancelled' => 'bg-red-100 text-red-800',
                                            ][$reservation->status] ?? 'bg-gray-100 text-gray-800';
                                        ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo e($badgeClass); ?>">
                                            <?php echo e(ucfirst($reservation->status)); ?>

                                        </span>
                                        <!--[if BLOCK]><![endif]--><?php if($reservation->status === 'honored' && $reservation->stay && $reservation->stay->status === 'in_progress'): ?>
                                            <span class="mt-1 block px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-500 text-white">Séjour en cours</span>
                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <!-- Bouton Éditer -->
                                        <button wire:click="edit(<?php echo e($reservation->id); ?>)" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                            Éditer
                                        </button>
                                        
                                        <!-- Bouton Transformer en Séjour (si Confirmée et Arrivée Aujourd'hui) -->
                                        <!--[if BLOCK]><![endif]--><?php if($reservation->status === 'confirmed' && $reservation->check_in_date->isToday()): ?>
                                            <button wire:click="honorReservation(<?php echo e($reservation->id); ?>)" 
                                                    onclick="return confirm('Confirmer le check-in et transformer en séjour ?')"
                                                    class="text-green-600 hover:text-green-900 mr-3">
                                                Check-in (Séjour)
                                            </button>
                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                                        <!-- Bouton Supprimer -->
                                        <button wire:click="delete(<?php echo e($reservation->id); ?>)" 
                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer la réservation #<?php echo e($reservation->id); ?>?')"
                                                class="text-red-600 hover:text-red-900">
                                            Supprimer
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                        Aucune réservation trouvée.
                                    </td>
                                </tr>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div class="mt-4">
                        <?php echo e($reservations->links()); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modale de Création / Édition -->
    <!--[if BLOCK]><![endif]--><?php if($isModalOpen): ?>
        <div class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50" id="my-modal">
            <div class="relative top-20 mx-auto p-5 border w-full max-w-3xl shadow-lg rounded-md bg-white">
                
                <!-- En-tête de la Modale -->
                <div class="flex justify-between items-center border-b pb-3">
                    <h3 class="text-2xl font-semibold text-gray-900">
                        <?php echo e($reservationId ? 'Éditer la Réservation #' . $reservationId : 'Créer une Nouvelle Réservation'); ?>

                    </h3>
                    <button wire:click="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Corps du Formulaire -->
                <form wire:submit.prevent="store" class="mt-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <!-- Section Client -->
                        <div class="md:col-span-2">
                            <h4 class="text-lg font-medium mb-3 border-b pb-1 text-indigo-600">Informations Client</h4>
                        </div>
                        
                        <!-- Sélection Client Existant -->
                        <div>
                            <label for="client_id" class="block text-sm font-medium text-gray-700">Client Existant</label>
                            <select wire:model.live="client_id" id="client_id" class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">-- Nouveau Client --</option>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($client->id); ?>"><?php echo e($client->first_name); ?> <?php echo e($client->last_name); ?> (<?php echo e($client->phone); ?>)</option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                        </div>
                        
                        <!-- Si Nouveau Client -->
                        <!--[if BLOCK]><![endif]--><?php if(!$client_id): ?>
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700">Prénom</label>
                                <input wire:model="first_name" type="text" id="first_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-xs"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700">Nom</label>
                                <input wire:model="last_name" type="text" id="last_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-xs"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">Téléphone</label>
                                <input wire:model="phone" type="text" id="phone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-xs"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                        <?php else: ?>
                            <!-- Champ vide pour garder l'alignement -->
                            <div></div>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                        <!-- Section Réservation -->
                        <div class="md:col-span-2 mt-4">
                            <h4 class="text-lg font-medium mb-3 border-b pb-1 text-indigo-600">Détails de la Réservation</h4>
                        </div>

                        <!-- Dates -->
                        <div>
                            <label for="check_in_date" class="block text-sm font-medium text-gray-700">Date d'Arrivée (Check-in)</label>
                            <input wire:model.live="check_in_date" type="date" id="check_in_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['check_in_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-xs"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                        <div>
                            <label for="check_out_date" class="block text-sm font-medium text-gray-700">Date de Départ (Check-out)</label>
                            <input wire:model.live="check_out_date" type="date" id="check_out_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['check_out_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-xs"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <!-- Type de Chambre -->
                        <div>
                            <label for="room_type" class="block text-sm font-medium text-gray-700">Type de Chambre Désiré</label>
                            <select wire:model.live="room_type" id="room_type" class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">-- Sélectionner un type --</option>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $roomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($type); ?>"><?php echo e(ucfirst($type)); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                        </div>
                        
                        <!-- Chambre Disponible -->
                        <div>
                            <label for="room_id" class="block text-sm font-medium text-gray-700">Chambre Assignée</label>
                            <select wire:model="room_id" id="room_id" class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm <?php $__errorArgs = ['room_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" <?php if(empty($availableRooms)): ?> disabled <?php endif; ?>>
                                <option value="">
                                    <!--[if BLOCK]><![endif]--><?php if(empty($availableRooms)): ?>
                                        Sélectionnez les dates et le type
                                    <?php else: ?>
                                        -- Choisir une Chambre --
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </option>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $availableRooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($room['id']); ?>">
                                        Chambre <?php echo e($room['name']); ?> (Capacité: <?php echo e($room['capacity']); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['room_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-xs"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            <!--[if BLOCK]><![endif]--><?php if(!empty($check_in_date) && !empty($check_out_date) && !empty($room_type) && empty($availableRooms)): ?>
                                <span class="text-red-500 text-xs mt-1 block">Aucune chambre de ce type n'est disponible pour ces dates.</span>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <!-- Statut -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Statut de la Réservation</label>
                            <select wire:model="status" id="status" class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="pending">En attente (Pending)</option>
                                <option value="confirmed">Confirmée</option>
                                <option value="cancelled">Annulée</option>
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-xs"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                        
                        <!-- Notes -->
                        <div class="md:col-span-2">
                            <label for="notes" class="block text-sm font-medium text-gray-700">Notes (Optionnel)</label>
                            <textarea wire:model="notes" id="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-xs"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                    </div>
                    
                    <!-- Pied de Modale (Boutons) -->
                    <div class="mt-6 flex justify-end">
                        <button type="button" wire:click="closeModal()" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg mr-2 transition duration-150 ease-in-out">
                            Annuler
                        </button>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition duration-150 ease-in-out">
                            <?php echo e($reservationId ? 'Sauvegarder les Modifications' : 'Créer la Réservation'); ?>

                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
</div>
<?php /**PATH C:\laragon\www\hotel-reservation-app\resources\views/livewire/reservation-manager.blade.php ENDPATH**/ ?>