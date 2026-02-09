<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shopping_cart', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('merchants_products_services')->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->json('attributes')->nullable(); // Size, Color, etc.
            $table->timestamps();
        });

        Schema::create('wish_list', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('merchants_products_services')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['user_id', 'product_id']); // Prevent duplicate wishlist items
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shopping_cart');
        Schema::dropIfExists('wish_list');
    }
};
