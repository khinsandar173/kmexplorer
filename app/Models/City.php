<?php

namespace App\Models;

use App\Enums\Country;
use App\Models\Concerns\HasContentTranslations;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class City extends Model
{
    use HasContentTranslations;

    protected $fillable = [
        'city_name',
        'country',
        'has_airport',
    ];

    protected function casts(): array
    {
        return [
            'country' => Country::class,
            'has_airport' => 'boolean',
        ];
    }

    protected function cityName(): Attribute
    {
        return Attribute::make(
            get: function (?string $value): ?string {
                if ($value === null || $value === '' || app()->getLocale() === 'en' || request()->routeIs('admin.*.edit', 'admin.*.create')) {
                    return $value;
                }

                $locale = app()->getLocale();

                // 1. Dynamic database translation
                $dbVal = $this->getTranslationValue('city_name', $locale);
                if ($dbVal !== null && $dbVal !== '') {
                    return $dbVal;
                }

                // 2. Static catalog.php fallback
                $slug = Str::slug($value);
                $key = "catalog.cities.{$slug}";
                $enValue = trans($key, [], 'en');
                $translated = trans($key);

                if (is_string($translated) && $translated !== $key && ($enValue === $key || $value === $enValue)) {
                    return $translated;
                }

                // 3. Canonical database column
                return $value;
            }
        );
    }

    public function places(): HasMany
    {
        return $this->hasMany(Place::class);
    }
}
