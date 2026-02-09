<?php

namespace Modules\Catalog\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Catalog\Models\Product;
use Modules\Catalog\Models\Merchant;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'merchant_id' => Merchant::factory(),
            'type' => $this->faker->randomElement(['product', 'service']),
            'name_en' => $this->faker->words(3, true),
            'name_ar' => $this->faker->words(3, true) . ' (AR)',
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'stock_qty' => $this->faker->numberBetween(0, 100),
        ];
    }
}
