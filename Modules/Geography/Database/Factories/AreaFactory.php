<?php

namespace Modules\Geography\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Geography\Models\Area;
use Modules\Geography\Models\Province;

class AreaFactory extends Factory
{
    protected $model = Area::class;

    public function definition(): array
    {
        return [
            'province_id' => Province::factory(),
            'name_en' => $this->faker->city() . ' Area',
            'name_ar' => $this->faker->city() . ' منطقة',
            'status' => 1,
        ];
    }
}
