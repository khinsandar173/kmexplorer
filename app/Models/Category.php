<?php

namespace App\Models;

use App\Models\Concerns\HasContentTranslations;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasContentTranslations;

    protected $fillable = [
        'category_name',
        'category_slug',
        'icon',
    ];

    protected function categoryName(): Attribute
    {
        return Attribute::make(
            get: function (?string $value, array $attributes): ?string {
                if ($value === null || $value === '' || app()->getLocale() === 'en' || request()->routeIs('admin.*.edit', 'admin.*.create')) {
                    return $value;
                }

                $locale = app()->getLocale();

                // 1. Dynamic database translation
                $dbVal = $this->getTranslationValue('category_name', $locale);
                if ($dbVal !== null && $dbVal !== '') {
                    return $dbVal;
                }

                // 2. Static catalog.php fallback
                $slug = $attributes['category_slug'] ?? Str::slug($value);
                $key = "catalog.categories.{$slug}";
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

    public function comparisons(): HasMany
    {
        return $this->hasMany(PlaceComparison::class);
    }
}
