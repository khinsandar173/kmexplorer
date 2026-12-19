<?php

namespace App\Models\Concerns;

use App\Models\ContentTranslation;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasContentTranslations
{
    public static function bootHasContentTranslations(): void
    {
        static::deleting(function ($model): void {
            $model->contentTranslations()->delete();
        });
    }

    public function contentTranslations(): MorphMany
    {
        return $this->morphMany(ContentTranslation::class, 'translatable');
    }

    public function getTranslationValue(string $field, ?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();

        if ($this->relationLoaded('contentTranslations')) {
            $record = $this->contentTranslations
                ->first(fn ($t) => $t->locale === $locale && $t->field === $field);

            return $record?->content;
        }

        return $this->contentTranslations()
            ->where('locale', $locale)
            ->where('field', $field)
            ->value('content');
    }

    public function getTranslationInput(string $field, string $locale, ?string $catalogFallbackKey = null): ?string
    {
        $dbVal = $this->getTranslationValue($field, $locale);
        if ($dbVal !== null && $dbVal !== '') {
            return $dbVal;
        }

        if ($catalogFallbackKey) {
            $translated = trans($catalogFallbackKey, [], $locale);
            if (is_string($translated) && $translated !== $catalogFallbackKey) {
                return $translated;
            }
        }

        return null;
    }

    public function setTranslationValue(string $locale, string $field, ?string $value): void
    {
        $trimmed = is_string($value) ? trim($value) : null;

        if ($trimmed === null || $trimmed === '') {
            $this->contentTranslations()
                ->where('locale', $locale)
                ->where('field', $field)
                ->delete();

            return;
        }

        $this->contentTranslations()->updateOrCreate(
            ['locale' => $locale, 'field' => $field],
            ['content' => $trimmed]
        );
    }

    public function syncTranslations(array $translations): void
    {
        $allowedLocales = ['my', 'ko'];

        foreach ($translations as $locale => $fields) {
            if (! in_array((string) $locale, $allowedLocales, true) || ! is_array($fields)) {
                continue;
            }
            foreach ($fields as $field => $value) {
                $this->setTranslationValue((string) $locale, (string) $field, is_string($value) ? $value : null);
            }
        }
    }
}
