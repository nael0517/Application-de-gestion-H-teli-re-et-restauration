<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue - Akany Taleva</title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .feature-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>
<body class="bg-gray-50">
    
    <!-- Navigation -->
    <nav class="bg-white shadow-sm fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <i class="fas fa-hotel text-indigo-600 text-2xl mr-2"></i>
                    <span class="text-2xl font-bold text-gray-800">Akany Taleva</span>
                </div>
                
                <div class="flex items-center space-x-4">
                    <?php if(Route::has('login')): ?>
                        <?php if(auth()->guard()->check()): ?>
                            <a href="<?php echo e(url('/dashboard')); ?>" class="text-gray-700 hover:text-indigo-600 font-medium transition">
                                <i class="fas fa-home mr-1"></i> Tableau de bord
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" class="text-gray-700 hover:text-indigo-600 font-medium transition">
                                <i class="fas fa-sign-in-alt mr-1"></i> Connexion
                            </a>
                            
                            <?php if(Route::has('register')): ?>
                                <a href="<?php echo e(route('register')); ?>" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition font-medium">
                                    <i class="fas fa-user-plus mr-1"></i> Inscription
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero-gradient pt-32 pb-20 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-5xl font-bold mb-6 leading-tight">
                        Gestion Hôtelière<br>Simplifiée et Efficace
                    </h1>
                    <p class="text-xl mb-8 text-indigo-100">
                        Gérez vos réservations, séjours, stocks et comptabilité en toute simplicité avec Akany Taleva.
                    </p>
                    <div class="flex space-x-4">
                        <a href="<?php echo e(route('login')); ?>" class="bg-white text-indigo-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition shadow-lg">
                            Commencer maintenant
                        </a>
                        <a href="#features" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-indigo-600 transition">
                            En savoir plus
                        </a>
                    </div>
                </div>
                
                <div class="hidden md:block">
                    <div class="animate-float">
                        <i class="fas fa-hotel text-white opacity-20" style="font-size: 20rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Features Section -->
    <section id="features" class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Fonctionnalités Principales</h2>
                <p class="text-xl text-gray-600">Tout ce dont vous avez besoin pour gérer votre établissement</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Réservations -->
                <div class="feature-card bg-white p-8 rounded-xl shadow-lg">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-calendar-check text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Réservations</h3>
                    <p class="text-gray-600 mb-4">
                        Gérez facilement vos réservations avec suivi en temps réel, alertes automatiques et gestion des annulations.
                    </p>
                    <ul class="text-gray-600 space-y-2">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Suivi des statuts</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Alertes intelligentes</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Gestion des chambres</li>
                    </ul>
                </div>
                
                <!-- Séjours -->
                <div class="feature-card bg-white p-8 rounded-xl shadow-lg">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-bed text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Séjours Clients</h3>
                    <p class="text-gray-600 mb-4">
                        Suivez les séjours en cours, gérez les check-in/check-out et maintenez une base clients complète.
                    </p>
                    <ul class="text-gray-600 space-y-2">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Base clients enrichie</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Historique complet</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Conformité légale</li>
                    </ul>
                </div>
                
                <!-- Stock -->
                <div class="feature-card bg-white p-8 rounded-xl shadow-lg">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-boxes text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Gestion de Stock</h3>
                    <p class="text-gray-600 mb-4">
                        Contrôlez vos stocks en temps réel, minimisez les pertes et optimisez vos approvisionnements.
                    </p>
                    <ul class="text-gray-600 space-y-2">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Suivi en temps réel</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Alertes de stock bas</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Rapports détaillés</li>
                    </ul>
                </div>
                
                <!-- Comptabilité -->
                <div class="feature-card bg-white p-8 rounded-xl shadow-lg">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-calculator text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Comptabilité</h3>
                    <p class="text-gray-600 mb-4">
                        Gérez votre comptabilité simplement avec facturation automatique et suivi financier précis.
                    </p>
                    <ul class="text-gray-600 space-y-2">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Facturation automatique</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Suivi des paiements</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Rapports financiers</li>
                    </ul>
                </div>
                
                <!-- Rapports -->
                <div class="feature-card bg-white p-8 rounded-xl shadow-lg">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-chart-line text-yellow-600 text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Rapports & Analyses</h3>
                    <p class="text-gray-600 mb-4">
                        Analysez vos performances avec des rapports détaillés et des statistiques en temps réel.
                    </p>
                    <ul class="text-gray-600 space-y-2">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Taux d'occupation</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Revenus détaillés</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Analyses prédictives</li>
                    </ul>
                </div>
                
                <!-- Utilisateurs -->
                <div class="feature-card bg-white p-8 rounded-xl shadow-lg">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-user-shield text-red-600 text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Gestion des Utilisateurs</h3>
                    <p class="text-gray-600 mb-4">
                        Contrôlez les accès et gérez les permissions de votre équipe en toute sécurité.
                    </p>
                    <ul class="text-gray-600 space-y-2">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Rôles personnalisés</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Permissions granulaires</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Audit des actions</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="bg-gradient-to-r from-indigo-600 to-purple-600 py-20">
        <div class="max-w-4xl mx-auto text-center px-4">
            <h2 class="text-4xl font-bold text-white mb-6">
                Prêt à transformer votre gestion hôtelière ?
            </h2>
            <p class="text-xl text-indigo-100 mb-8">
                Rejoignez Akany Taleva dès aujourd'hui et optimisez votre établissement.
            </p>
            <a href="<?php echo e(route('register')); ?>" class="inline-block bg-white text-indigo-600 px-10 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition shadow-xl">
                <i class="fas fa-rocket mr-2"></i>Commencer gratuitement
            </a>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">
                        <i class="fas fa-hotel mr-2"></i>Akany Taleva
                    </h3>
                    <p class="text-gray-400">
                        Solution complète de gestion hôtelière et de restauration.
                    </p>
                </div>
                
                <div>
                    <h4 class="font-bold mb-4">Produit</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#features" class="hover:text-white transition">Fonctionnalités</a></li>
                        <li><a href="#" class="hover:text-white transition">Tarifs</a></li>
                        <li><a href="#" class="hover:text-white transition">Documentation</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-bold mb-4">Support</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Centre d'aide</a></li>
                        <li><a href="#" class="hover:text-white transition">Contact</a></li>
                        <li><a href="#" class="hover:text-white transition">Formation</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-bold mb-4">Légal</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Confidentialité</a></li>
                        <li><a href="#" class="hover:text-white transition">Conditions</a></li>
                        <li><a href="#" class="hover:text-white transition">CGU</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; <?php echo e(date('Y')); ?> Akany Taleva. Tous droits réservés. | Version 1.0</p>
            </div>
        </div>
    </footer>
    
    <script>
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
    
</body>
</html><?php /**PATH C:\laragon\www\hotel-reservation-app\resources\views/welcome.blade.php ENDPATH**/ ?>