<?php

namespace Modules\Sales\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Sales\Models\OrderItem;
use Modules\Catalog\Models\Product;

class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        $product = Product::inRandomOrder()->first();
        if (!$product) {
            $product = Product::factory()->create();
        }

        return [
            'product_id' => $product->id,
            'product_name' => $product->name_en, // Snapshot
            'price' => $product->price, // Snapshot
            'quantity' => $this->faker->numberBetween(1, 5),
            'attributes' => json_encode(['size' => 'M', 'color' => 'Red']), // Dummy attributes
        ];
    }
}
