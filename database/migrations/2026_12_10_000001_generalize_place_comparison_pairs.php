<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->renamePlaceColumn('myanmar_place_id', 'place_a_id');
        $this->renamePlaceColumn('korea_place_id', 'place_b_id');

        DB::table('place_comparisons')->orderBy('id')->each(function (object $row): void {
            $decoded = json_decode((string) $row->climate_info, true);

            if (! is_array($decoded) || (! isset($decoded['myanmar']) && ! isset($decoded['korea']))) {
                return;
            }

            DB::table('place_comparisons')->where('id', $row->id)->update([
                'climate_info' => json_encode([
                    'a' => [
                        'summary' => $decoded['myanmar']['summary'] ?? null,
                        'best_season' => $decoded['myanmar']['best_season'] ?? null,
                    ],
                    'b' => [
                        'summary' => $decoded['korea']['summary'] ?? null,
                        'best_season' => $decoded['korea']['best_season'] ?? null,
                    ],
                ], JSON_UNESCAPED_UNICODE),
            ]);
        });

        if (! Schema::hasTable('content_translations')) {
            return;
        }

        foreach ([
            'climate_myanmar_summary' => 'climate_a_summary',
            'climate_myanmar_season' => 'climate_a_season',
            'climate_korea_summary' => 'climate_b_summary',
            'climate_korea_season' => 'climate_b_season',
        ] as $from => $to) {
            DB::table('content_translations')->where('field', $from)->update(['field' => $to]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('content_translations')) {
            foreach ([
                'climate_a_summary' => 'climate_myanmar_summary',
                'climate_a_season' => 'climate_myanmar_season',
                'climate_b_summary' => 'climate_korea_summary',
                'climate_b_season' => 'climate_korea_season',
            ] as $from => $to) {
                DB::table('content_translations')->where('field', $from)->update(['field' => $to]);
            }
        }

        DB::table('place_comparisons')->orderBy('id')->each(function (object $row): void {
            $decoded = json_decode((string) $row->climate_info, true);

            if (! is_array($decoded) || (! isset($decoded['a']) && ! isset($decoded['b']))) {
                return;
            }

            DB::table('place_comparisons')->where('id', $row->id)->update([
                'climate_info' => json_encode([
                    'myanmar' => [
                        'summary' => $decoded['a']['summary'] ?? null,
                        'best_season' => $decoded['a']['best_season'] ?? null,
                    ],
                    'korea' => [
                        'summary' => $decoded['b']['summary'] ?? null,
                        'best_season' => $decoded['b']['best_season'] ?? null,
                    ],
                ], JSON_UNESCAPED_UNICODE),
            ]);
        });

        $this->renamePlaceColumn('place_b_id', 'korea_place_id');
        $this->renamePlaceColumn('place_a_id', 'myanmar_place_id');
    }

    private function renamePlaceColumn(string $from, string $to): void
    {
        if (! Schema::hasColumn('place_comparisons', $from) || Schema::hasColumn('place_comparisons', $to)) {
            return;
        }

        Schema::table('place_comparisons', function (Blueprint $table) use ($from) {
            $table->dropForeign("place_comparisons_{$from}_foreign");
        });

        DB::statement("ALTER TABLE `place_comparisons` CHANGE `{$from}` `{$to}` BIGINT UNSIGNED NOT NULL");

        Schema::table('place_comparisons', function (Blueprint $table) use ($to) {
            $table->foreign($to)->references('id')->on('places')->cascadeOnDelete();
        });
    }
};
