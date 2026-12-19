<?php

namespace App\Models;

use App\Models\Concerns\HasContentTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class PlaceComparison extends Model
{
    use HasContentTranslations;

    protected $fillable = [
        'category_id',
        'place_a_id',
        'place_b_id',
        'comparison_title',
        'similarity_reason',
        'climate_info',
        'historical_context',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
        ];
    }

    protected function comparisonTitle(): Attribute
    {
        return $this->translatedTextAttribute('comparison_title');
    }

    protected function similarityReason(): Attribute
    {
        return $this->translatedTextAttribute('similarity_reason');
    }

    protected function historicalContext(): Attribute
    {
        return $this->translatedTextAttribute('historical_context');
    }

    protected function climateInfo(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes): ?array {
                $decoded = is_string($value) ? json_decode($value, true) : $value;
                $base = self::normalizeClimateSides(is_array($decoded) ? $decoded : null);

                if (app()->getLocale() === 'en' || request()->routeIs('admin.*.edit', 'admin.*.create')) {
                    return $base;
                }

                $locale = app()->getLocale();
                $resolved = $base;
                $slug = Str::slug((string) ($attributes['comparison_title'] ?? ''));

                if ($slug !== '' && $base !== null) {
                    $key = "catalog.comparisons.{$slug}.climate_info";
                    $english = trans($key, [], 'en');
                    $translated = trans($key);
                    $englishSides = is_array($english) ? self::normalizeClimateSides($english) : null;
                    $translatedSides = is_array($translated) ? self::normalizeClimateSides($translated) : null;

                    if (is_array($translatedSides) && ($englishSides === null || $base == $englishSides)) {
                        $resolved = $translatedSides;
                    }
                }

                $fieldMap = [
                    'climate_a_summary' => ['a', 'summary'],
                    'climate_a_season' => ['a', 'best_season'],
                    'climate_b_summary' => ['b', 'summary'],
                    'climate_b_season' => ['b', 'best_season'],
                ];

                foreach ($fieldMap as $field => [$side, $subKey]) {
                    $dbVal = $this->getTranslationValue($field, $locale);
                    if ($dbVal !== null && $dbVal !== '') {
                        $resolved ??= [
                            'a' => ['summary' => null, 'best_season' => null],
                            'b' => ['summary' => null, 'best_season' => null],
                        ];
                        $resolved[$side][$subKey] = $dbVal;
                    }
                }

                return $resolved;
            },
            set: function (?array $value): array {
                $normalized = self::normalizeClimateSides($value);

                return [
                    'climate_info' => $normalized === null ? null : json_encode($normalized, JSON_UNESCAPED_UNICODE),
                ];
            },
        );
    }

    public static function normalizeClimateSides(?array $climate): ?array
    {
        if ($climate === null) {
            return null;
        }

        $left = $climate['a'] ?? $climate['myanmar'] ?? null;
        $right = $climate['b'] ?? $climate['korea'] ?? null;

        if (! is_array($left) && ! is_array($right)) {
            return null;
        }

        $side = function (mixed $value): array {
            $value = is_array($value) ? $value : [];

            return [
                'summary' => $value['summary'] ?? null,
                'best_season' => $value['best_season'] ?? null,
            ];
        };

        return [
            'a' => $side($left),
            'b' => $side($right),
        ];
    }

    protected function translatedTextAttribute(string $field): Attribute
    {
        return Attribute::make(
            get: function (?string $value, array $attributes) use ($field): ?string {
                if ($value === null || $value === '' || app()->getLocale() === 'en' || request()->routeIs('admin.*.edit', 'admin.*.create')) {
                    return $value;
                }

                $locale = app()->getLocale();
                $dbVal = $this->getTranslationValue($field, $locale);
                if ($dbVal !== null && $dbVal !== '') {
                    return $dbVal;
                }

                $slug = Str::slug((string) ($attributes['comparison_title'] ?? ''));
                if ($slug !== '') {
                    $key = "catalog.comparisons.{$slug}.{$field}";
                    $enValue = trans($key, [], 'en');
                    $translated = trans($key);

                    if (is_string($translated) && $translated !== $key && ($enValue === $key || $value === $enValue)) {
                        return $translated;
                    }
                }

                return $value;
            }
        );
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function placeA(): BelongsTo
    {
        return $this->belongsTo(Place::class, 'place_a_id');
    }

    public function placeB(): BelongsTo
    {
        return $this->belongsTo(Place::class, 'place_b_id');
    }

    public function scopeForPair(Builder $query, int $leftId, int $rightId): Builder
    {
        return $query->where(function (Builder $pair) use ($leftId, $rightId) {
            $pair->where(function (Builder $forward) use ($leftId, $rightId) {
                $forward->where('place_a_id', $leftId)->where('place_b_id', $rightId);
            })->orWhere(function (Builder $reverse) use ($leftId, $rightId) {
                $reverse->where('place_a_id', $rightId)->where('place_b_id', $leftId);
            });
        });
    }

    public function oppositePlace(Place $place): ?Place
    {
        if ((int) $this->place_a_id === (int) $place->id) {
            return $this->placeB ?? Place::query()->find($this->place_b_id);
        }

        if ((int) $this->place_b_id === (int) $place->id) {
            return $this->placeA ?? Place::query()->find($this->place_a_id);
        }

        return null;
    }

    /**
     * @return array{summary: ?string, best_season: ?string}
     */
    public function climateFor(Place $place): array
    {
        $climate = $this->climate_info ?? [];
        $side = (int) $this->place_a_id === (int) $place->id ? 'a' : 'b';
        $notes = is_array($climate[$side] ?? null) ? $climate[$side] : [];

        return [
            'summary' => $notes['summary'] ?? null,
            'best_season' => $notes['best_season'] ?? null,
        ];
    }
}
