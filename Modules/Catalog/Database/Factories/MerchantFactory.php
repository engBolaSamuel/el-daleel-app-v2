<?php

namespace Modules\Catalog\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Catalog\Models\Merchant;
use Modules\Catalog\Models\SubCategory;
use App\Models\User;
use Modules\Geography\Models\Street;

class MerchantFactory extends Factory
{
    protected $model = Merchant::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'sub_category_id' => SubCategory::factory(),
            'street_id' => Street::factory(),
            'name' => $this->faker->company(),
            'commission_rate' => $this->faker->randomFloat(2, 0, 15),
        ];
    }
}
