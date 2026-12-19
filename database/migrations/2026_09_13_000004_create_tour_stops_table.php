<?php

use App\Models\Tour;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_stops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->foreignId('place_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('day_number');
            $table->unsignedTinyInteger('sort_order')->default(1);
            $table->timestamps();

            $table->index(['tour_id', 'day_number', 'sort_order']);
        });

        Tour::query()->each(function (Tour $tour) {
            if (! $tour->place_id) {
                return;
            }

            $tour->stops()->create([
                'place_id' => $tour->place_id,
                'day_number' => 1,
                'sort_order' => 1,
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_stops');
    }
};
