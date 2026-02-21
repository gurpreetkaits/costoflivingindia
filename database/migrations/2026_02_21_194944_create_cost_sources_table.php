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
        Schema::create('cost_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cost_item_id')->constrained()->cascadeOnDelete();
            $table->string('source_name');
            $table->string('source_url')->nullable();
            $table->string('source_type')->default('survey'); // survey, government, website, aggregator
            $table->date('collected_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cost_sources');
    }
};
