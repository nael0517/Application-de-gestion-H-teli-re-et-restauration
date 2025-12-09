<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Akany Taleva</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        .bg-gradient-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        
        .input-focus {
            transition: all 0.3s ease;
        }
        
        .input-focus:focus {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.1);
        }
        
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-20px) rotate(5deg); }
            66% { transform: translateY(-10px) rotate(-5deg); }
        }
        
        .btn-hover {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-hover::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }
        
        .btn-hover:hover::before {
            left: 100%;
        }
        
        .btn-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }
    </style>
</head>
<body class="bg-gradient-custom min-h-screen flex items-center justify-center p-4">
    
    <!-- Decorative Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <i class="fas fa-hotel absolute top-20 left-10 text-white opacity-10 text-6xl float-animation"></i>
        <i class="fas fa-bed absolute bottom-20 right-10 text-white opacity-10 text-6xl float-animation" style="animation-delay: 2s;"></i>
        <i class="fas fa-key absolute top-40 right-20 text-white opacity-10 text-5xl float-animation" style="animation-delay: 4s;"></i>
        <i class="fas fa-calendar-check absolute bottom-40 left-20 text-white opacity-10 text-5xl float-animation" style="animation-delay: 1s;"></i>
    </div>
    
    <div class="w-full max-w-5xl mx-auto relative z-10">
        <div class="grid md:grid-cols-2 gap-0 shadow-2xl rounded-2xl overflow-hidden">
            
            <!-- Left Side - Branding -->
            <div class="bg-white bg-opacity-10 backdrop-filter backdrop-blur-lg p-12 text-white hidden md:flex flex-col justify-center">
                <div class="mb-8">
                    <div class="flex items-center mb-6">
                        <i class="fas fa-hotel text-5xl mr-4"></i>
                        <h1 class="text-4xl font-bold">Akany Taleva</h1>
                    </div>
                    <p class="text-xl text-indigo-100 leading-relaxed">
                        Votre solution complète de gestion hôtelière et restauration
                    </p>
                </div>
                
                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="bg-white bg-opacity-20 rounded-full p-3 mr-4">
                            <i class="fas fa-calendar-check text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg mb-1">Réservations Simplifiées</h3>
                            <p class="text-indigo-100 text-sm">Gérez vos réservations en toute simplicité</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="bg-white bg-opacity-20 rounded-full p-3 mr-4">
                            <i class="fas fa-chart-line text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg mb-1">Analyses en Temps Réel</h3>
                            <p class="text-indigo-100 text-sm">Suivez vos performances instantanément</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="bg-white bg-opacity-20 rounded-full p-3 mr-4">
                            <i class="fas fa-shield-alt text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg mb-1">Sécurité Maximale</h3>
                            <p class="text-indigo-100 text-sm">Vos données sont protégées</p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-12 pt-8 border-t border-white border-opacity-20">
                    <p class="text-indigo-100 text-sm">
                        <i class="fas fa-quote-left mr-2"></i>
                        Une solution qui a transformé notre façon de gérer notre établissement
                        <i class="fas fa-quote-right ml-2"></i>
                    </p>
                    <p class="text-white font-semibold mt-2 text-sm">- Taleva Bungalow</p>
                </div>
            </div>
            
            <!-- Right Side - Login Form -->
            <div class="glass-effect p-12">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">Bon retour !</h2>
                    <p class="text-gray-600">Connectez-vous à votre compte</p>
                </div>
                
                <!-- Session Status -->
                <?php if(session('status')): ?>
                    <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <span><?php echo e(session('status')); ?></span>
                        </div>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="<?php echo e(route('login')); ?>">
                    <?php echo csrf_field(); ?>
                    
                    <!-- Email Address -->
                    <div class="mb-6">
                        <label for="email" class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-envelope mr-2 text-indigo-600"></i>Adresse Email
                        </label>
                        <div class="relative">
                            <input 
                                id="email" 
                                type="email" 
                                name="email" 
                                value="<?php echo e(old('email')); ?>" 
                                required 
                                autofocus 
                                autocomplete="username"
                                class="input-focus w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-indigo-600"
                                placeholder="votre@email.com"
                            />
                            <i class="fas fa-user absolute right-4 top-4 text-gray-400"></i>
                        </div>
                        <?php if($errors->get('email')): ?>
                            <p class="mt-2 text-red-600 text-sm flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                <?php echo e($errors->first('email')); ?>

                            </p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Password -->
                    <div class="mb-6">
                        <label for="password" class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-lock mr-2 text-indigo-600"></i>Mot de passe
                        </label>
                        <div class="relative">
                            <input 
                                id="password" 
                                type="password" 
                                name="password" 
                                required 
                                autocomplete="current-password"
                                class="input-focus w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-indigo-600"
                                placeholder="••••••••"
                            />
                            <button 
                                type="button" 
                                onclick="togglePassword()"
                                class="absolute right-4 top-4 text-gray-400 hover:text-gray-600"
                            >
                                <i id="toggleIcon" class="fas fa-eye"></i>
                            </button>
                        </div>
                        <?php if($errors->get('password')): ?>
                            <p class="mt-2 text-red-600 text-sm flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                <?php echo e($errors->first('password')); ?>

                            </p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between mb-6">
                        <label class="flex items-center cursor-pointer">
                            <input 
                                id="remember_me" 
                                type="checkbox" 
                                name="remember"
                                class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"
                            />
                            <span class="ml-2 text-sm text-gray-600">Se souvenir de moi</span>
                        </label>
                        
                        <?php if(Route::has('password.request')): ?>
                            <a href="<?php echo e(route('password.request')); ?>" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                                Mot de passe oublié ?
                            </a>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Login Button -->
                    <button 
                        type="submit" 
                        class="btn-hover w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold py-3 rounded-lg mb-4"
                    >
                        <i class="fas fa-sign-in-alt mr-2"></i>Se connecter
                    </button>
                    
                    <!-- Register Link -->
                    <?php if(Route::has('register')): ?>
                        <div class="text-center">
                            <p class="text-gray-600 text-sm">
                                Pas encore de compte ?
                                <a href="<?php echo e(route('register')); ?>" class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                    Créer un compte
                                </a>
                            </p>
                        </div>
                    <?php endif; ?>
                </form>
                
                <!-- Divider -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <p class="text-center text-gray-500 text-sm">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Connexion sécurisée avec cryptage SSL
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Back to Home -->
        <div class="text-center mt-6">
            <a  class="inline-flex items-center text-white hover:text-indigo-200 transition">
                <i class="fas fa-arrow-left mr-2"></i>
                Retour à l'accueil
            </a>
        </div>
    </div>
    
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
        
        // Auto-hide status messages
        setTimeout(function() {
            const statusAlert = document.querySelector('[role="alert"]');
            if (statusAlert) {
                statusAlert.style.transition = 'opacity 0.5s';
                statusAlert.style.opacity = '0';
                setTimeout(() => statusAlert.remove(), 500);
            }
        }, 5000);
    </script>
</body>
</html><?php /**PATH C:\laragon\www\hotel-reservation-app\resources\views/auth/login.blade.php ENDPATH**/ ?>