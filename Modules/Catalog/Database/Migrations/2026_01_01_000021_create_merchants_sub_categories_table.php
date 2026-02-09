<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merchants_sub_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('merchants_categories')->onDelete('cascade'); // Subcategory belongs to Category
            $table->string('name_en', 100);
            $table->string('name_ar', 100)->nullable();
            $table->string('slug', 100)->unique();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merchants_sub_categories');
    }
};
