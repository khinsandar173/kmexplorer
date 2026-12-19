<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('places', function (Blueprint $table) {
            $table->string('featured_food')->nullable()->after('food_info');
        });

        $dishes = [
            'shwedagon-pagoda' => 'Mohinga',
            'bagan-temple-plains' => 'Shan noodles',
            'gyeongbokgung-palace' => 'Bibimbap',
            'jeju-olle-trails' => 'Jeju black pork',
            'inle-lake' => 'Lake-caught fish',
            'mandalay-royal-palace' => 'Mandalay mont',
            'bulguksa-temple' => 'Hwangnam rice cake',
            'gamcheon-culture-village' => 'Milmyeon',
            'kyaiktiyo-golden-rock' => 'Mon curry',
            'uppatasanti-pagoda' => 'Shan noodles',
            'ngapali-beach' => 'Grilled prawns',
            'u-bein-bridge' => 'Amarapura noodles',
            'bukchon-hanok-village' => 'Samgyetang',
            'haeundae-beach' => 'Milmyeon',
            'songdo-central-park' => 'Jjajangmyeon',
            'seongsan-ilchulbong' => 'Abalone porridge',
            'namsan-seoul-tower' => 'Myeongdong street food',
        ];

        foreach ($dishes as $slug => $dish) {
            DB::table('places')->where('slug', $slug)->update(['featured_food' => $dish]);
        }
    }

    public function down(): void
    {
        Schema::table('places', function (Blueprint $table) {
            $table->dropColumn('featured_food');
        });
    }
};
