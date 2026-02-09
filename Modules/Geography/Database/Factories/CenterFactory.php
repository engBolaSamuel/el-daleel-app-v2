<?php

namespace Modules\Geography\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Geography\Models\Center;
use Modules\Geography\Models\Area;

class CenterFactory extends Factory
{
    protected $model = Center::class;

    public function definition(): array
    {
        return [
            'area_id' => Area::factory(),
            'name_en' => $this->faker->citySuffix() . ' Center',
            'name_ar' => $this->faker->citySuffix() . ' مركز',
            'status' => 1,
        ];
    }
}
