<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->constrained()->cascadeOnDelete();
            $table->string('contributor_name')->nullable();
            $table->string('contributor_email')->nullable();
            $table->text('description')->nullable();
            $table->text('tips')->nullable();
            $table->string('status')->default('published'); // published, flagged, removed
            $table->integer('flag_count')->default(0);
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });

        Schema::create('contribution_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contribution_id')->constrained()->cascadeOnDelete();
            $table->string('category_label');
            $table->decimal('amount', 10, 2);
            $table->string('unit')->default('per month');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contribution_prices');
        Schema::dropIfExists('contributions');
    }
};
