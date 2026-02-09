<?php

namespace Modules\Geography\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Geography\Models\Street;
use Modules\Geography\Models\Center;

class StreetFactory extends Factory
{
    protected $model = Street::class;

    public function definition(): array
    {
        return [
            'center_id' => Center::factory(),
            'name_en' => $this->faker->streetName(),
            'name_ar' => $this->faker->streetName(),
            'status' => 1,
        ];
    }
}
