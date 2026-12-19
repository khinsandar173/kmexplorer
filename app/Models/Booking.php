<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'tour_id',
        'travel_date',
        'guests',
        'notes',
        'unit_price',
        'total_price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
            'guests' => 'integer',
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
            'status' => BookingStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function formattedTotal(): string
    {
        $currency = $this->tour?->currencyCode() ?? '';

        return trim(number_format((float) $this->total_price).' '.$currency);
    }
}
