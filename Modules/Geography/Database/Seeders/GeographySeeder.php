<?php

namespace Modules\Geography\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Geography\Models\Province;
use Modules\Geography\Models\Area;
use Modules\Geography\Models\Center;
use Modules\Geography\Models\Street;

class GeographySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 3 Provinces
        $provinces = Province::factory()->count(3)->create();

        foreach ($provinces as $province) {
            // Create 3 Areas for each Province
            $areas = Area::factory()->count(3)->create([
                'province_id' => $province->id,
            ]);

            foreach ($areas as $area) {
                // Create 3 Centers for each Area
                $centers = Center::factory()->count(3)->create([
                    'area_id' => $area->id,
                ]);

                foreach ($centers as $center) {
                    // Create 5 Streets for each Center
                    Street::factory()->count(5)->create([
                        'center_id' => $center->id,
                    ]);
                }
            }
        }
    }
}
