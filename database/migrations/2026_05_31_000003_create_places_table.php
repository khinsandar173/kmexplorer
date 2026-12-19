<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('places', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->constrained('cities')->cascadeOnDelete();
            $table->enum('country', ['Myanmar', 'Korea']);
            $table->string('place_name');
            $table->string('slug')->unique();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->text('description')->nullable();
            $table->text('food_info')->nullable();
            $table->text('weather_info')->nullable();
            $table->text('culture_info')->nullable();
            $table->string('thumbnail')->nullable();
            $table->timestamps();

            $table->index('country');
            $table->index('city_id');

            if (DB::getDriverName() !== 'sqlite') {
                $table->fullText(['place_name', 'description']);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};
