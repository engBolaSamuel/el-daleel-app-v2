<?php

namespace Modules\Geography\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Geography\Models\Province;

class ProvinceFactory extends Factory
{
    protected $model = Province::class;

    public function definition(): array
    {
        return [
            'name_en' => $this->faker->unique()->city() . ' Province',
            'name_ar' => $this->faker->unique()->city() . ' محافظة',
            'status' => 1,
        ];
    }
}
