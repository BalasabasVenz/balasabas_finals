<?php

namespace Database\Seeders;

use App\Models\BoatType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BoatTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $boatTypes = [
            [
                'name' => 'Speedboat',
                'description' => 'Fast motorized boat for quick island hopping',
            ],
            [
                'name' => 'Banca',
                'description' => 'Traditional Filipino outrigger boat',
            ],
            [
                'name' => 'Ferry',
                'description' => 'Large passenger vessel for inter-island travel',
            ],
            [
                'name' => 'Yacht',
                'description' => 'Luxury recreational boat for leisure cruises',
            ],
            [
                'name' => 'Fishing Boat',
                'description' => 'Commercial boat designed for fishing operations',
            ],
            [
                'name' => 'Catamaran',
                'description' => 'Multi-hulled boat for stable and smooth sailing',
            ],
        ];

        foreach ($boatTypes as $type) {
            BoatType::create($type);
        }
    }
}

