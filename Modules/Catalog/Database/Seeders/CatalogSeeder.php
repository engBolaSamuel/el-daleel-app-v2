<?php

namespace Modules\Catalog\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Catalog\Models\Category;
use Modules\Catalog\Models\SubCategory;
use Modules\Catalog\Models\Merchant;
use Modules\Catalog\Models\Product;

class CatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 5 Categories
        $categories = Category::factory()->count(5)->create();

        foreach ($categories as $category) {
            // Create 3 SubCategories per Category
            $subCategories = SubCategory::factory()->count(3)->create([
                'category_id' => $category->id,
            ]);

            foreach ($subCategories as $subCategory) {
                // Create 5 Merchants per SubCategory
                $merchants = Merchant::factory()->count(5)->create([
                    'sub_category_id' => $subCategory->id,
                ]);

                foreach ($merchants as $merchant) {
                    // Create 10 Products per Merchant
                    Product::factory()->count(10)->create([
                        'merchant_id' => $merchant->id,
                    ]);
                }
            }
        }
    }
}
