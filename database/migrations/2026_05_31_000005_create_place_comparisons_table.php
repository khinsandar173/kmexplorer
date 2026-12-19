<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('place_comparisons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('place_a_id')->constrained('places')->cascadeOnDelete();
            $table->foreignId('place_b_id')->constrained('places')->cascadeOnDelete();
            $table->string('comparison_title');
            $table->text('similarity_reason');
            $table->json('climate_info')->nullable();
            $table->text('historical_context')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('place_comparisons');
    }
};
