<?php

namespace Modules\Catalog\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Catalog\Models\Category;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->jobTitle();
        return [
            'name_en' => $name,
            'name_ar' => $name . ' (AR)',
            'slug' => Str::slug($name),
        ];
    }
}
