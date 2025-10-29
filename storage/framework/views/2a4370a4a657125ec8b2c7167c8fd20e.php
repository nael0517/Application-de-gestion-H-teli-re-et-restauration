<div class="p-6 bg-gray-100 min-h-screen">
    <!-- Alpine.js est souvent inclus dans layouts.app, mais je le laisse ici par sécurité -->
    <script src="//unpkg.com/alpinejs" defer></script> 
    
    <style>
        /* S'assurer que le modal est bien positionné au-dessus de tout */
        .modal-overlay {
            background-color: rgba(0, 0, 0, 0.5);
        }
    </style>

    <h1 class="text-3xl font-bold mb-6 text-gray-800">Gestion des Clients</h1>

    <!-- Message de session -->
    <!--[if BLOCK]><![endif]--><?php if(session()->has('message')): ?>
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
            class="bg-indigo-500 text-white p-4 rounded-lg mb-6 shadow-md transition duration-300 ease-in-out">
            <?php echo e(session('message')); ?>

        </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

    <!-- En-tête de la table (Recherche et Bouton Ajouter) -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 space-y-4 md:space-y-0">
        <input type="text" wire:model.live="search" placeholder="Rechercher par nom ou email..."
            class="w-full md:w-1/3 p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150" />
        
        <button wire:click="create()"
            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-6 rounded-lg shadow-lg transition duration-300 ease-in-out transform hover:scale-105">
            Ajouter un Nouveau Client
        </button>
    </div>

    <!-- Table des Clients -->
    <div class="bg-white rounded-xl shadow-2xl overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-indigo-50 border-b border-indigo-200">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rôle</th>
                    <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo e($client->name); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo e($client->email); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                <?php echo e($client->role === 'manager' ? 'bg-purple-100 text-purple-800' : 'bg-green-100 text-green-800'); ?>">
                                <?php echo e(ucfirst($client->role)); ?>

                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium space-x-2">
                            <button wire:click="edit(<?php echo e($client->id); ?>)"
                                class="text-indigo-600 hover:text-indigo-900 transition duration-150">
                                Éditer
                            </button>
                            <button wire:click="openDeleteModal(<?php echo e($client->id); ?>)"
                                class="text-red-600 hover:text-red-900 transition duration-150">
                                Supprimer
                            </button>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">
                            Aucun client trouvé.
                        </td>
                    </tr>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        <?php echo e($clients->links()); ?>

    </div>

    <!-- Modal de Création/Édition -->
    <div x-data="{ isModalOpen: <?php if ((object) ('isModalOpen') instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('isModalOpen'->value()); ?>')<?php echo e('isModalOpen'->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('isModalOpen'); ?>')<?php endif; ?> }">
        <div x-show="isModalOpen" x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-90"
            class="fixed inset-0 z-50 overflow-y-auto modal-overlay flex justify-center items-center p-4"
            style="display: none;">

            <!-- Modal Content (wire:ignore.self pour éviter les conflits d'Alpine) -->
            <div wire:ignore.self 
                 
                 @click.away="$wire.closeClientModal()"
                class="bg-white rounded-xl shadow-3xl w-full max-w-lg p-8 transform transition-all">
                
                <div class="flex justify-between items-start border-b pb-3 mb-4">
                    <h3 class="text-2xl font-bold text-gray-800">
                        <?php echo e($clientId ? 'Éditer le Client' : 'Créer un Nouveau Client'); ?>

                    </h3>
                    
                    <button wire:click="closeClientModal" class="text-gray-400 hover:text-gray-600 transition">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Formulaire -->
                <form wire:submit.prevent="store">
                    <div class="space-y-4">
                        <!-- Champ Nom -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
                            <input type="text" id="name" wire:model.defer="name"
                                class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-xs mt-1"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <!-- Champ Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" id="email" wire:model.defer="email"
                                class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-xs mt-1"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <!-- Champ Mot de passe (requis pour la création ou optionnel pour l'édition) -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">
                                Mot de passe (<?php echo e($clientId ? 'Laisser vide pour ne pas changer' : 'Requis'); ?>)
                            </label>
                            <input type="password" id="password" wire:model.defer="password"
                                class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-xs mt-1"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <!-- Champ Rôle -->
                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-700">Rôle</label>
                            <select id="role" wire:model.defer="role"
                                class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="client">Client</option>
                                <option value="manager">Manager</option>
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-xs mt-1"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                    </div>

                    <!-- Boutons du formulaire -->
                    <div class="mt-6 pt-4 border-t flex justify-end space-x-3">
                        
                        <button type="button" wire:click="closeClientModal" 
                            class="py-2 px-4 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition duration-150">
                            Annuler
                        </button>
                        <button type="submit"
                            class="py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
                            <?php echo e($clientId ? 'Sauvegarder les Modifications' : 'Créer le Client'); ?>

                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Modal de Confirmation de Suppression -->
    <div x-data="{ isDeleteModalOpen: <?php if ((object) ('isDeleteModalOpen') instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('isDeleteModalOpen'->value()); ?>')<?php echo e('isDeleteModalOpen'->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('isDeleteModalOpen'); ?>')<?php endif; ?> }">
        <div x-show="isDeleteModalOpen" x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-90"
            class="fixed inset-0 z-50 overflow-y-auto modal-overlay flex justify-center items-center p-4"
            style="display: none;">

            <!-- Modal Content -->
            <div wire:ignore.self @click.away="$wire.closeDeleteModal()" 
                class="bg-white rounded-xl shadow-3xl w-full max-w-md p-6 transform transition-all">
                
                <h3 class="text-xl font-bold text-red-700 mb-4">Confirmer la Suppression</h3>
                <p class="text-gray-700 mb-6">
                    Êtes-vous sûr de vouloir supprimer ce client ? Cette action est irréversible.
                </p>

                <!-- Boutons de suppression -->
                <div class="flex justify-end space-x-3">
                    <button type="button" wire:click="closeDeleteModal"
                        class="py-2 px-4 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition duration-150">
                        Annuler
                    </button>
                    <button type="button" wire:click="delete"
                        class="py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150">
                        Supprimer Définitivement
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
<?php /**PATH C:\laragon\www\hotel-reservation-app\resources\views/livewire/client-manager.blade.php ENDPATH**/ ?>