<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Tour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = Booking::query()
            ->where('user_id', $request->user()->id)
            ->with(['tour.place', 'tour.stops.place'])
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function store(StoreBookingRequest $request, Tour $tour): RedirectResponse
    {
        abort_unless($tour->is_published, 404);

        $guests = $request->integer('guests');
        $unitPrice = (float) $tour->price;

        Booking::query()->create([
            'user_id' => $request->user()->id,
            'tour_id' => $tour->id,
            'travel_date' => $request->date('travel_date'),
            'guests' => $guests,
            'notes' => $request->input('notes'),
            'unit_price' => $unitPrice,
            'total_price' => $unitPrice * $guests,
            'status' => BookingStatus::PENDING,
        ]);

        return redirect()
            ->route('bookings.index')
            ->with('success', __('pages.bookings.submitted'));
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        abort_unless($booking->status === BookingStatus::PENDING, 422);

        $booking->update([
            'status' => BookingStatus::CANCELLED,
        ]);

        return redirect()
            ->route('bookings.index')
            ->with('success', __('messages.booking_cancelled'));
    }
}
