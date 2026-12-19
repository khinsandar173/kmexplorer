<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('places', function (Blueprint $table) {
            $table->string('photo_credit')->nullable()->after('thumbnail');
        });

        Schema::table('place_images', function (Blueprint $table) {
            $table->string('photo_credit')->nullable()->after('image_path');
        });
    }

    public function down(): void
    {
        Schema::table('places', function (Blueprint $table) {
            $table->dropColumn('photo_credit');
        });

        Schema::table('place_images', function (Blueprint $table) {
            $table->dropColumn('photo_credit');
        });
    }
};
