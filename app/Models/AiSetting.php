<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;

class AiSetting extends Model
{
    public const CACHE_KEY = 'ai_settings.active';

    public const PROVIDER_GEMINI = 'gemini';

    public const PROVIDER_OPENAI = 'openai';

    protected $fillable = [
        'provider',
        'model_name',
        'api_key',
        'is_active',
        'temperature',
        'max_tokens',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'temperature' => 'float',
            'max_tokens' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * Encrypt API keys at rest while gracefully handling plain-text fallback values in tests/seeds.
     */
    protected function apiKey(): Attribute
    {
        return Attribute::make(
            get: function (?string $value): ?string {
                if ($value === null || $value === '') {
                    return null;
                }

                try {
                    return Crypt::decryptString($value);
                } catch (DecryptException) {
                    return $value;
                }
            },
            set: function (?string $value): ?string {
                if ($value === null || trim($value) === '') {
                    return null;
                }

                return Crypt::encryptString(trim($value));
            },
        );
    }

    public function hasApiKey(): bool
    {
        return filled($this->api_key);
    }

    public function maskedApiKey(): string
    {
        $raw = $this->api_key;
        if (! filled($raw)) {
            return '';
        }

        $length = strlen($raw);
        if ($length <= 8) {
            return '••••••••';
        }

        return substr($raw, 0, 4).'••••••••'.substr($raw, -4);
    }
}
