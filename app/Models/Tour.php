<?php

namespace App\Models;

use App\Enums\Country;
use App\Models\Concerns\HasContentTranslations;
use App\Models\Concerns\HasReviews;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tour extends Model
{
    use HasContentTranslations, HasReviews;

    protected $fillable = [
        'place_id',
        'title',
        'slug',
        'description',
        'duration_days',
        'price',
        'max_guests',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'duration_days' => 'integer',
            'max_guests' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    protected function title(): Attribute
    {
        return $this->translatedAttribute('title');
    }

    protected function description(): Attribute
    {
        return $this->translatedAttribute('description');
    }

    protected function translatedAttribute(string $field): Attribute
    {
        return Attribute::make(
            get: function (?string $value, array $attributes) use ($field): ?string {
                if ($value === null || $value === '' || app()->getLocale() === 'en' || request()->routeIs('admin.*.edit', 'admin.*.create')) {
                    return $value;
                }

                $locale = app()->getLocale();

                // 1. Dynamic database translation entered via Admin Dashboard
                $dbVal = $this->getTranslationValue($field, $locale);
                if ($dbVal !== null && $dbVal !== '') {
                    return $dbVal;
                }

                // 2. Static catalog.php dictionary fallback
                $slug = $attributes['slug'] ?? '';
                if ($slug !== '') {
                    $key = "catalog.tours.{$slug}.{$field}";
                    $enValue = trans($key, [], 'en');
                    $translated = trans($key);

                    if (is_string($translated) && $translated !== $key && ($enValue === $key || $value === $enValue)) {
                        return $translated;
                    }
                }

                // 3. Canonical database column fallback
                return $value;
            }
        );
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::created(function (Tour $tour) {
            if ($tour->place_id && $tour->stops()->doesntExist()) {
                $tour->stops()->create([
                    'place_id' => $tour->place_id,
                    'day_number' => 1,
                    'sort_order' => 1,
                ]);
            }
        });
    }

    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }

    public function stops(): HasMany
    {
        return $this->hasMany(TourStop::class)
            ->orderBy('day_number')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function syncStops(array $stops): void
    {
        $this->stops()->delete();

        foreach (array_values($stops) as $index => $stop) {
            $this->stops()->create([
                'place_id' => (int) $stop['place_id'],
                'day_number' => (int) $stop['day_number'],
                'sort_order' => $index + 1,
            ]);
        }

        $firstPlaceId = (int) ($stops[0]['place_id'] ?? 0);

        if ($firstPlaceId && $this->place_id !== $firstPlaceId) {
            $this->update(['place_id' => $firstPlaceId]);
            $this->setRelation('place', Place::query()->find($firstPlaceId));
        }

        $this->unsetRelation('stops');
    }

    public function isBundle(): bool
    {
        $placeIds = $this->relationLoaded('stops')
            ? $this->stops->pluck('place_id')
            : $this->stops()->pluck('place_id');

        return $placeIds->unique()->count() > 1;
    }

    public function itineraryLabel(): string
    {
        $this->loadMissing('stops.place');

        $label = $this->stops
            ->unique('place_id')
            ->map(fn (TourStop $stop) => $stop->place?->place_name)
            ->filter()
            ->values()
            ->implode(' → ');

        return $label !== '' ? $label : (string) ($this->place?->place_name ?? '');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function currencyCode(): string
    {
        return $this->place?->country === Country::MYANMAR ? 'MMK' : 'KRW';
    }

    public function formattedPrice(): string
    {
        return number_format((float) $this->price).' '.$this->currencyCode();
    }

    public function durationLabel(): string
    {
        return trans_choice('pages.tours.duration', $this->duration_days, [
            'count' => $this->duration_days,
        ]);
    }
}
