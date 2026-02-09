<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('order_head')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('merchants_products_services')->onDelete('cascade'); // Assuming product_id refers to merchants_products_services
            $table->string('product_name'); // Snapshot
            $table->decimal('price', 10, 2); // Snapshot
            $table->integer('quantity');
            $table->json('attributes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
