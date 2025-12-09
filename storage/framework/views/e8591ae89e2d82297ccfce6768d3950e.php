<?php

use Illuminate\Support\Facades\Auth;

$user = Auth::user();
$role = $user ? ucfirst($user->role) : 'Utilisateur';

// Données fictives pour la démonstration (à remplacer par vos vraies données)
$stats = [
    'reservations_jour' => 8,
    'reservations_attente' => 3,
    'sejours_actifs' => 12,
    'chambres_disponibles' => 5,
    'chambres_total' => 20,
    'revenus_mois' => 4250000,
    'taux_occupation' => 75
];

$reservations_recentes = [
    ['client' => 'Jean Dupont', 'chambre' => '101', 'date' => '2024-11-28', 'statut' => 'confirmé'],
    ['client' => 'Marie Randria', 'chambre' => '205', 'date' => '2024-11-29', 'statut' => 'en_attente'],
    ['client' => 'Paul Martin', 'chambre' => '308', 'date' => '2024-11-30', 'statut' => 'confirmé'],
];

// Vérifier les permissions utilisateur
$canAccessStaffArea = $user && $user->can('access-staff-area');
$canManageUsers = $user && $user->can('manage-users');

?>

<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\AppLayout::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                <i class="fas fa-chart-line mr-2"></i><?php echo e(__("Tableau de Bord")); ?>

            </h2>
            <span class="bg-indigo-100 text-indigo-800 px-4 py-2 rounded-full text-sm font-semibold">
                <i class="fas fa-user-tag mr-1"></i><?php echo e($role); ?>

            </span>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Message de bienvenue -->
            <div class="mb-6 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold mb-2">
                            Bonjour, <?php echo e($user->name ?? 'Utilisateur'); ?> ! 👋
                        </h3>
                        <p class="text-indigo-100">
                            Voici un aperçu de votre activité aujourd'hui - <?php echo e(now()->format('d/m/Y')); ?>

                        </p>
                    </div>
                    <div class="hidden md:block">
                        <i class="fas fa-hotel text-white opacity-30 text-6xl"></i>
                    </div>
                </div>
            </div>

            <?php if($canAccessStaffArea): ?>
            <!-- Cartes de statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                
                <!-- Réservations du jour -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-blue-100 dark:bg-blue-900 rounded-full p-3">
                            <i class="fas fa-calendar-check text-blue-600 dark:text-blue-300 text-2xl"></i>
                        </div>
                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded-full">
                            +2 aujourd'hui
                        </span>
                    </div>
                    <h4 class="text-gray-500 dark:text-gray-400 text-sm font-medium mb-1">Réservations du jour</h4>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white"><?php echo e($stats['reservations_jour']); ?></p>
                    <div class="mt-3 flex items-center text-sm">
                        <i class="fas fa-clock text-yellow-500 mr-2"></i>
                        <span class="text-yellow-600 dark:text-yellow-400 font-medium"><?php echo e($stats['reservations_attente']); ?> en attente</span>
                    </div>
                </div>

                <!-- Séjours actifs -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-green-100 dark:bg-green-900 rounded-full p-3">
                            <i class="fas fa-bed text-green-600 dark:text-green-300 text-2xl"></i>
                        </div>
                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded-full">
                            En cours
                        </span>
                    </div>
                    <h4 class="text-gray-500 dark:text-gray-400 text-sm font-medium mb-1">Séjours actifs</h4>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white"><?php echo e($stats['sejours_actifs']); ?></p>
                    <div class="mt-3">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-600 dark:text-gray-400">Taux d'occupation</span>
                            <span class="font-semibold text-gray-900 dark:text-white"><?php echo e($stats['taux_occupation']); ?>%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: <?php echo e($stats['taux_occupation']); ?>%"></div>
                        </div>
                    </div>
                </div>

                <!-- Chambres disponibles -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-purple-100 dark:bg-purple-900 rounded-full p-3">
                            <i class="fas fa-door-open text-purple-600 dark:text-purple-300 text-2xl"></i>
                        </div>
                        <span class="bg-purple-100 text-purple-800 text-xs font-semibold px-2 py-1 rounded-full">
                            Sur <?php echo e($stats['chambres_total']); ?>

                        </span>
                    </div>
                    <h4 class="text-gray-500 dark:text-gray-400 text-sm font-medium mb-1">Chambres disponibles</h4>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white"><?php echo e($stats['chambres_disponibles']); ?></p>
                    <div class="mt-3 flex items-center text-sm text-gray-600 dark:text-gray-400">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span><?php echo e($stats['chambres_total'] - $stats['chambres_disponibles']); ?> occupées</span>
                    </div>
                </div>

                <!-- Revenus du mois -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-yellow-100 dark:bg-yellow-900 rounded-full p-3">
                            <i class="fas fa-coins text-yellow-600 dark:text-yellow-300 text-2xl"></i>
                        </div>
                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded-full">
                            +12%
                        </span>
                    </div>
                    <h4 class="text-gray-500 dark:text-gray-400 text-sm font-medium mb-1">Revenus du mois</h4>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white"><?php echo e(number_format($stats['revenus_mois'], 0, ',', ' ')); ?> Ar</p>
                    <div class="mt-3 flex items-center text-sm text-green-600 dark:text-green-400">
                        <i class="fas fa-arrow-up mr-2"></i>
                        <span>Par rapport au mois dernier</span>
                    </div>
                </div>

            </div>

            <!-- Section avec deux colonnes -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                
                <!-- Réservations récentes -->
                <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white flex items-center">
                            <i class="fas fa-list text-indigo-600 mr-2"></i>
                            Réservations récentes
                        </h3>
                        <a href="<?php echo e(route('reservations.index')); ?>" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                            Voir tout <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200 dark:border-gray-700">
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600 dark:text-gray-400">Client</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600 dark:text-gray-400">Chambre</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600 dark:text-gray-400">Date</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600 dark:text-gray-400">Statut</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600 dark:text-gray-400">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $reservations_recentes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <td class="py-4 px-4">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-indigo-100 dark:bg-indigo-900 rounded-full flex items-center justify-center mr-3">
                                                <span class="text-indigo-600 dark:text-indigo-300 font-semibold text-sm">
                                                    <?php echo e(strtoupper(substr($reservation['client'], 0, 2))); ?>

                                                </span>
                                            </div>
                                            <span class="font-medium text-gray-900 dark:text-white"><?php echo e($reservation['client']); ?></span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-gray-700 dark:text-gray-300">
                                        <span class="bg-gray-100 dark:bg-gray-700 px-3 py-1 rounded-full text-sm font-medium">
                                            <?php echo e($reservation['chambre']); ?>

                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-gray-700 dark:text-gray-300">
                                        <?php echo e(\Carbon\Carbon::parse($reservation['date'])->format('d/m/Y')); ?>

                                    </td>
                                    <td class="py-4 px-4">
                                        <?php if($reservation['statut'] === 'confirmé'): ?>
                                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                <i class="fas fa-check-circle mr-1"></i>Confirmé
                                            </span>
                                        <?php else: ?>
                                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                <i class="fas fa-clock mr-1"></i>En attente
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4 px-4">
                                        <a href="<?php echo e(route('reservations.index')); ?>" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Actions rapides -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                        <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                        Actions rapides
                    </h3>
                    
                    <div class="space-y-3">
                        <a href="<?php echo e(route('reservations.index')); ?>" class="flex items-center p-4 bg-indigo-50 dark:bg-indigo-900 hover:bg-indigo-100 dark:hover:bg-indigo-800 rounded-lg transition group">
                            <div class="bg-indigo-600 rounded-lg p-2 mr-3 group-hover:scale-110 transition">
                                <i class="fas fa-calendar-plus text-white"></i>
                            </div>
                            <span class="font-medium text-gray-900 dark:text-white">Gérer les réservations</span>
                        </a>
                        
                        <a href="<?php echo e(route('clients.index')); ?>" class="flex items-center p-4 bg-purple-50 dark:bg-purple-900 hover:bg-purple-100 dark:hover:bg-purple-800 rounded-lg transition group">
                            <div class="bg-purple-600 rounded-lg p-2 mr-3 group-hover:scale-110 transition">
                                <i class="fas fa-users text-white"></i>
                            </div>
                            <span class="font-medium text-gray-900 dark:text-white">Gérer les clients</span>
                        </a>
                        
                        <a href="<?php echo e(route('rooms.index')); ?>" class="flex items-center p-4 bg-green-50 dark:bg-green-900 hover:bg-green-100 dark:hover:bg-green-800 rounded-lg transition group">
                            <div class="bg-green-600 rounded-lg p-2 mr-3 group-hover:scale-110 transition">
                                <i class="fas fa-door-open text-white"></i>
                            </div>
                            <span class="font-medium text-gray-900 dark:text-white">Gérer les chambres</span>
                        </a>
                        
                        <?php if($canManageUsers): ?>
                        <a href="<?php echo e(route('users.index')); ?>" class="flex items-center p-4 bg-blue-50 dark:bg-blue-900 hover:bg-blue-100 dark:hover:bg-blue-800 rounded-lg transition group">
                            <div class="bg-blue-600 rounded-lg p-2 mr-3 group-hover:scale-110 transition">
                                <i class="fas fa-user-shield text-white"></i>
                            </div>
                            <span class="font-medium text-gray-900 dark:text-white">Gérer les utilisateurs</span>
                        </a>
                        <?php endif; ?>

                        <a href="<?php echo e(route('profile.edit')); ?>" class="flex items-center p-4 bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 rounded-lg transition group">
                            <div class="bg-gray-600 rounded-lg p-2 mr-3 group-hover:scale-110 transition">
                                <i class="fas fa-user-cog text-white"></i>
                            </div>
                            <span class="font-medium text-gray-900 dark:text-white">Mon profil</span>
                        </a>
                    </div>

                    <!-- Alertes -->
                    <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <h4 class="font-semibold text-gray-900 dark:text-white mb-3 flex items-center">
                            <i class="fas fa-bell text-red-500 mr-2"></i>
                            Alertes
                        </h4>
                        <div class="space-y-2">
                            <div class="flex items-start p-3 bg-red-50 dark:bg-red-900 rounded-lg">
                                <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-300 mt-1 mr-2"></i>
                                <div>
                                    <p class="text-sm font-medium text-red-900 dark:text-red-100">3 réservations à confirmer</p>
                                    <p class="text-xs text-red-700 dark:text-red-200">Avant fin de journée</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start p-3 bg-yellow-50 dark:bg-yellow-900 rounded-lg">
                                <i class="fas fa-info-circle text-yellow-600 dark:text-yellow-300 mt-1 mr-2"></i>
                                <div>
                                    <p class="text-sm font-medium text-yellow-900 dark:text-yellow-100"><?php echo e($stats['chambres_disponibles']); ?> chambres disponibles</p>
                                    <p class="text-xs text-yellow-700 dark:text-yellow-200">Pour les prochaines réservations</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Graphique d'occupation (placeholder) -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white flex items-center">
                        <i class="fas fa-chart-area text-indigo-600 mr-2"></i>
                        Taux d'occupation - 7 derniers jours
                    </h3>
                    <select class="border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                        <option>Cette semaine</option>
                        <option>Ce mois</option>
                        <option>Cette année</option>
                    </select>
                </div>
                
                <!-- Graphique simple avec barres CSS -->
                <div class="flex items-end justify-between h-48 space-x-2">
                    <?php $__currentLoopData = ['Lun' => 65, 'Mar' => 78, 'Mer' => 82, 'Jeu' => 70, 'Ven' => 88, 'Sam' => 95, 'Dim' => 72]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jour => $taux): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex-1 flex flex-col items-center">
                        <div class="w-full bg-gradient-to-t from-indigo-500 to-purple-500 rounded-t-lg hover:from-indigo-600 hover:to-purple-600 transition-all duration-300 cursor-pointer" 
                             style="height: <?php echo e($taux); ?>%"
                             title="<?php echo e($taux); ?>%">
                        </div>
                        <span class="text-xs text-gray-600 dark:text-gray-400 mt-2 font-medium"><?php echo e($jour); ?></span>
                        <span class="text-xs text-gray-500 dark:text-gray-500"><?php echo e($taux); ?>%</span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <?php else: ?>
            <!-- Message pour utilisateurs sans accès au staff area -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 text-center">
                <div class="mb-4">
                    <i class="fas fa-lock text-gray-400 text-6xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Accès limité</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6">
                    Vous n'avez pas les permissions nécessaires pour accéder aux fonctionnalités de gestion.
                </p>
                <a href="<?php echo e(route('profile.edit')); ?>" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-user mr-2"></i>
                    Voir mon profil
                </a>
            </div>
            <?php endif; ?>

        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\laragon\www\hotel-reservation-app\resources\views/dashboard.blade.php ENDPATH**/ ?>