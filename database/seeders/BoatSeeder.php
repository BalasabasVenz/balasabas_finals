<?php

namespace Database\Seeders;

use App\Models\Boat;
use App\Models\BoatType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BoatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $boatTypeIds = BoatType::pluck('id')->toArray();

        $boats = [
            [
                'name' => 'Island Hopper 1',
                'boat_type_id' => $boatTypeIds[0] ?? null, // Speedboat
                'trips_per_day' => 5,
                'location_notes' => 'Docked at Port A, Cebu',
            ],
            [
                'name' => 'Sea Breeze',
                'boat_type_id' => $boatTypeIds[1] ?? null, // Banca
                'trips_per_day' => 3,
                'location_notes' => 'Boracay Station 1',
            ],
            [
                'name' => 'Ocean Spirit',
                'boat_type_id' => $boatTypeIds[2] ?? null, // Ferry
                'trips_per_day' => 2,
                'location_notes' => 'Manila to Batangas route',
            ],
            [
                'name' => 'Royal Wave',
                'boat_type_id' => $boatTypeIds[3] ?? null, // Yacht
                'trips_per_day' => 1,
                'location_notes' => 'Puerto Princesa Marina',
            ],
            [
                'name' => 'Blue Marlin',
                'boat_type_id' => $boatTypeIds[4] ?? null, // Fishing Boat
                'trips_per_day' => 6,
                'location_notes' => 'General Santos Fish Port',
            ],
            [
                'name' => 'Twin Sails',
                'boat_type_id' => $boatTypeIds[5] ?? null, // Catamaran
                'trips_per_day' => 4,
                'location_notes' => 'Siargao Island Resort',
            ],
            [
                'name' => 'Swift Arrow',
                'boat_type_id' => $boatTypeIds[0] ?? null, // Speedboat
                'trips_per_day' => 7,
                'location_notes' => 'El Nido, Palawan',
            ],
            [
                'name' => 'Sunrise Express',
                'boat_type_id' => $boatTypeIds[1] ?? null, // Banca
                'trips_per_day' => 4,
                'location_notes' => 'Coron Island Tours',
            ],
        ];

        foreach ($boats as $boat) {
            Boat::create($boat);
        }
    }
}

