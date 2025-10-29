<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('room_types')->insert([
            ['name' => 'Chambre Simple', 'price' => 50.00, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Chambre Double', 'price' => 80.00, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Suite Familiale', 'price' => 150.00, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
