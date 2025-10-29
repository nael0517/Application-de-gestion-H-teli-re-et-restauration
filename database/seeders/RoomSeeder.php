<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Supposons que vous ayez déjà des RoomTypes créés (ID 1, 2, 3...)

        // Exemple de création de chambres pour un RoomType avec l'ID 1
        $roomsData = [
            // CORRECTION: Utilisez 'room_number' ici au lieu de 'number'
            ['room_number' => 101, 'room_type_id' => 1, 'status' => 'available'],
            ['room_number' => 102, 'room_type_id' => 1, 'status' => 'available'],
            ['room_number' => 201, 'room_type_id' => 2, 'status' => 'available'],
            ['room_number' => 202, 'room_type_id' => 2, 'status' => 'unavailable'],
        ];

        foreach ($roomsData as $data) {
            Room::create($data);
        }
    }
}
