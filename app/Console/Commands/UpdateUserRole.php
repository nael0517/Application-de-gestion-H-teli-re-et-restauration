<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class UpdateUserRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    // Syntaxe: php artisan app:update-role [email] {role}
    protected $signature = 'app:update-role {email} {role=admin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Met à jour le rôle d\'un utilisateur spécifique par son email.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $email = $this->argument('email');
        $role = $this->argument('role');

        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("Aucun utilisateur trouvé avec l'email: {$email}");
            return Command::FAILURE;
        }

        // Vérification des rôles valides
        $validRoles = [User::ROLE_ADMIN, User::ROLE_CLIENT];
        if (!in_array($role, $validRoles)) {
            $this->error("Le rôle '{$role}' n'est pas valide. Rôles valides: " . implode(', ', $validRoles));
            return Command::FAILURE;
        }

        $user->role = $role;
        $user->save();

        $this->info("Le rôle de l'utilisateur {$user->email} a été mis à jour à '{$role}' avec succès.");
        return Command::SUCCESS;
    }
}
