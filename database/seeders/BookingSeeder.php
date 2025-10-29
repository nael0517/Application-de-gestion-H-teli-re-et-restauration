<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

// IMPORTS DES MODÈLES
use App\Models\User;
use App\Models\Client;
use App\Models\Room;
use App\Models\Booking;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Vider les tables des réservations, utilisateurs et clients
        DB::table('bookings')->truncate();
        DB::table('users')->truncate();
        DB::table('clients')->truncate();


        // 1. Créer un utilisateur Admin (pour la connexion)
        $adminUser = User::create([
            'name' => 'Admin Hotel',
            'email' => 'admin@hotel.com',
            'password' => \Hash::make('password'), 
            'role' => 'admin', 
        ]);

        // 2. Créer quelques clients pour les réservations
        $client1 = Client::create([
            'user_id' => $adminUser->id, 
            'first_name' => 'Alice',
            'last_name' => 'Dupont',
            'email' => 'alice@client.com',
            'phone' => '0611223344',
        ]);

        $client2 = Client::create([
            'user_id' => $adminUser->id,
            'first_name' => 'Bob',
            'last_name' => 'Martin',
            'email' => 'bob@client.com',
            'phone' => '0755667788',
        ]);


        // 3. Récupérer les chambres disponibles
        $rooms = Room::all();
        
        $room101 = $rooms->firstWhere('number', '101');
        $room201 = $rooms->firstWhere('number', '201');
        $room301 = $rooms->firstWhere('number', '301');


        // 4. Créer des réservations
        if ($room101 && $room201 && $room301) {

            // Réservation passée (Room 101 - Standard)
            Booking::create([
                'room_id' => $room101->id,
                'client_id' => $client1->id,
                'check_in_date' => Carbon::now()->subDays(10)->format('Y-m-d'),
                'check_out_date' => Carbon::now()->subDays(7)->format('Y-m-d'),
                'total_price' => 300.00,
                'status' => 'completed', 
            ]);

            // Réservation en cours (Room 201 - Deluxe)
            Booking::create([ 
                'room_id' => $room201->id,
                'client_id' => $client2->id,
                'check_in_date' => Carbon::now()->subDay()->format('Y-m-d'),
                'check_out_date' => Carbon::now()->addDays(5)->format('Y-m-d'),
                'total_price' => 1080.00,
                'status' => 'checked_in', 
            ]);

            // Réservation future (Room 301 - Suite)
            Booking::create([ 
                'room_id' => $room301->id,
                'client_id' => $client1->id,
                'check_in_date' => Carbon::now()->addDays(15)->format('Y-m-d'),
                'check_out_date' => Carbon::now()->addDays(18)->format('Y-m-d'),
                'total_price' => 1050.00,
                'status' => 'pending', 
            ]);
            
            // Mettre à jour le statut des chambres pour les réservations en cours/futures
            // **CE SONT LES LIGNES CORRIGÉES**
            $room201->update(['status' => 'occupied']);
            $room301->update(['status' => 'reserved']);
        }
    }
}
