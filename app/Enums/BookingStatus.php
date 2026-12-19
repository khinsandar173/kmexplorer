<?php

namespace App\Enums;

enum BookingStatus: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => __('pages.status.pending'),
            self::CONFIRMED => __('pages.status.confirmed'),
            self::CANCELLED => __('pages.status.cancelled'),
        };
    }
}
