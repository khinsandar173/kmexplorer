<?php

namespace App\Models;

use App\Enums\Country;
use App\Models\Concerns\HasContentTranslations;
use App\Models\Concerns\HasReviews;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Place extends Model
{
    use HasContentTranslations, HasReviews;

    protected $fillable = [
        'city_id',
        'country',
        'place_name',
        'slug',
        'latitude',
        'longitude',
        'description',
        'food_info',
        'featured_food',
        'weather_info',
        'culture_info',
        'thumbnail',
        'photo_credit',
    ];

    protected function casts(): array
    {
        return [
            'country' => Country::class,
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
        ];
    }

    protected function placeName(): Attribute
    {
        return $this->translatedAttribute('place_name');
    }

    protected function description(): Attribute
    {
        return $this->translatedAttribute('description');
    }

    protected function foodInfo(): Attribute
    {
        return $this->translatedAttribute('food_info');
    }

    protected function featuredFood(): Attribute
    {
        return $this->translatedAttribute('featured_food');
    }

    protected function weatherInfo(): Attribute
    {
        return $this->translatedAttribute('weather_info');
    }

    protected function cultureInfo(): Attribute
    {
        return $this->translatedAttribute('culture_info');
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
                    $key = "catalog.places.{$slug}.{$field}";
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

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PlaceImage::class)->orderBy('sort_order');
    }

    public function tours(): HasMany
    {
        return $this->hasMany(Tour::class);
    }

    public function itineraryTours(): BelongsToMany
    {
        return $this->belongsToMany(Tour::class, 'tour_stops')->distinct();
    }

    public function comparisonsAsFirst(): HasMany
    {
        return $this->hasMany(PlaceComparison::class, 'place_a_id');
    }

    public function comparisonsAsSecond(): HasMany
    {
        return $this->hasMany(PlaceComparison::class, 'place_b_id');
    }

    public function allComparisons(): Collection
    {
        return $this->comparisonsAsFirst
            ->merge($this->comparisonsAsSecond)
            ->unique('id')
            ->sortByDesc('is_featured')
            ->values();
    }

    public function thumbnailUrl(): ?string
    {
        if (! $this->thumbnail) {
            return null;
        }

        return str_starts_with($this->thumbnail, 'http')
            ? $this->thumbnail
            : asset('storage/'.$this->thumbnail);
    }

    public function heroUrl(): ?string
    {
        if ($thumbnail = $this->thumbnailUrl()) {
            return $thumbnail;
        }

        return $this->firstGalleryImage()?->url();
    }

    public function heroCredit(): ?string
    {
        if ($this->thumbnail) {
            return $this->photo_credit;
        }

        return $this->firstGalleryImage()?->photo_credit;
    }

    protected function firstGalleryImage(): ?PlaceImage
    {
        return $this->relationLoaded('images')
            ? $this->images->first()
            : $this->images()->first();
    }
}
