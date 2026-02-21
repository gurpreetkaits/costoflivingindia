<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cost_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cost_category_id')->constrained()->cascadeOnDelete();
            $table->string('item_name');
            $table->string('description')->nullable();
            $table->decimal('price_min', 10, 2);
            $table->decimal('price_max', 10, 2);
            $table->decimal('price_avg', 10, 2);
            $table->string('unit')->default('per month'); // per month, per kg, per liter, per trip, etc.
            $table->string('currency', 5)->default('INR');
            $table->timestamps();

            $table->index(['city_id', 'cost_category_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cost_items');
    }
};
