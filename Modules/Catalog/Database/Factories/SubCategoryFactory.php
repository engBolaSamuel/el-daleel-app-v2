<?php

namespace Modules\Catalog\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Catalog\Models\SubCategory;
use Modules\Catalog\Models\Category;
use Illuminate\Support\Str;

class SubCategoryFactory extends Factory
{
    protected $model = SubCategory::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->jobTitle();
        return [
            'category_id' => Category::factory(),
            'name_en' => $name,
            'name_ar' => $name . ' (AR)',
            'slug' => Str::slug($name),
        ];
    }
}
