<?php

namespace App\Enums;

enum Country: string
{
    case MYANMAR = 'Myanmar';
    case KOREA = 'Korea';

    public function label(): string
    {
        return match ($this) {
            self::MYANMAR => __('pages.country.myanmar'),
            self::KOREA => __('pages.country.korea'),
        };
    }

    public function opposite(): self
    {
        return match ($this) {
            self::MYANMAR => self::KOREA,
            self::KOREA => self::MYANMAR,
        };
    }
}
