<?php

namespace Modules\Recruitment\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Recruitment\Models\Job;
use Modules\Catalog\Models\Merchant;

class JobFactory extends Factory
{
    protected $model = Job::class;

    public function definition(): array
    {
        return [
            'merchant_id' => Merchant::inRandomOrder()->first()->id ?? Merchant::factory(),
            'title' => $this->faker->jobTitle,
            'description' => $this->faker->paragraph,
            'is_active' => $this->faker->boolean(80),
        ];
    }
}
