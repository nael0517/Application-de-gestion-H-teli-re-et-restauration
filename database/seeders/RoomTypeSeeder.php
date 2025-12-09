<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RoomType;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Famillial', 'description' => 'Grande chambre familiale', 'base_price' => 5000.00, 'max_guests' => 5],
            ['name' => 'Single',    'description' => 'Chambre simple',           'base_price' => 2500.00, 'max_guests' => 1],
            ['name' => 'Double',    'description' => 'Chambre double',           'base_price' => 3500.00, 'max_guests' => 2],
            ['name' => 'Suite',     'description' => 'Suite de luxe',            'base_price' => 8000.00, 'max_guests' => 4],
        ];

        foreach ($types as $t) {
            RoomType::updateOrCreate(['name' => $t['name']], $t);
        }
    }
}
