<?php

namespace App\Http\Controllers;

use App\Enums\Country;
use App\Enums\UserRole;
use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\City;
use App\Models\ContactMessage;
use App\Models\Place;
use App\Models\PlaceComparison;
use App\Models\Review;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

class DashboardController extends Controller
{
    /**
     * Handle the admin dashboard.
     */
    public function admin(Request $request): Response|RedirectResponse
    {
        if ($redirect = $this->ensureRole($request, UserRole::ADMIN)) {
            return $redirect;
        }

        $myanmarCount = Place::query()->where('country', Country::MYANMAR)->count();
        $koreaCount = Place::query()->where('country', Country::KOREA)->count();
        $placeTotal = $myanmarCount + $koreaCount;

        $reviewTotal = Review::query()->count();
        $reviewAvg = $reviewTotal > 0 ? number_format((float) Review::query()->avg('rating'), 1) : null;

        return response()->view('dashboard.admin', [
            'title' => __('messages.admin_dashboard_title'),
            'subtitle' => __('messages.admin_dashboard_subtitle'),
            'role' => UserRole::ADMIN,
            'stats' => [
                [
                    'label' => __('messages.destinations'),
                    'value' => number_format($placeTotal),
                    'description' => __('messages.admin_stat_places_desc'),
                    'accent' => true,
                ],
                [
                    'label' => app()->getLocale() === 'en' ? 'Tour packages' : __('messages.tour_packages'),
                    'value' => number_format(Tour::query()->count()),
                    'description' => __('messages.admin_stat_tours_desc', ['count' => number_format(Tour::query()->published()->count())]),
                    'accent' => false,
                ],
                [
                    'label' => __('messages.admin_stat_pending_bookings'),
                    'value' => number_format(Booking::query()->where('status', BookingStatus::PENDING)->count()),
                    'description' => __('messages.admin_stat_bookings_desc', ['count' => number_format(Booking::query()->count())]),
                    'accent' => false,
                ],
                [
                    'label' => __('messages.reviews'),
                    'value' => number_format($reviewTotal),
                    'description' => $reviewAvg !== null
                        ? __('messages.admin_stat_reviews_avg', ['avg' => $reviewAvg])
                        : __('messages.admin_stat_inquiries_desc', ['count' => number_format(ContactMessage::query()->where('is_read', false)->count())]),
                    'accent' => false,
                ],
            ],
            'myanmarCount' => $myanmarCount,
            'koreaCount' => $koreaCount,
            'myanmarPct' => $placeTotal > 0 ? (int) round(($myanmarCount / $placeTotal) * 100) : 0,
            'koreaPct' => $placeTotal > 0 ? (int) round(($koreaCount / $placeTotal) * 100) : 0,
            'recentPlaces' => Place::query()->with(['city.contentTranslations', 'contentTranslations'])->latest()->limit(6)->get(),
            'featuredComparisons' => PlaceComparison::query()
                ->with(['placeA.contentTranslations', 'placeB.contentTranslations', 'category.contentTranslations', 'contentTranslations'])
                ->where('is_featured', true)
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }

    /**
     * Handle the user dashboard.
     */
    public function user(Request $request): Response|RedirectResponse
    {
        if ($redirect = $this->ensureRole($request, UserRole::USER)) {
            return $redirect;
        }

        $myanmarCount = Place::query()->where('country', Country::MYANMAR)->count();
        $koreaCount = Place::query()->where('country', Country::KOREA)->count();

        return response()->view('dashboard.user', [
            'title' => __('messages.user_dashboard_title'),
            'subtitle' => __('messages.user_dashboard_subtitle'),
            'role' => UserRole::USER,
            'myanmarCount' => $myanmarCount,
            'koreaCount' => $koreaCount,
            'bookingCount' => Booking::query()->where('user_id', $request->user()->id)->count(),
            'recentPlaces' => Place::query()->with('city')->latest()->limit(6)->get(),
            'recentBookings' => Booking::query()
                ->where('user_id', $request->user()->id)
                ->with(['tour.place'])
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }

    /**
     * Handle the users management page (Admin only).
     */
    public function users(Request $request): Response|RedirectResponse
    {
        if ($redirect = $this->ensureRole($request, UserRole::ADMIN)) {
            return $redirect;
        }

        return response()->view('dashboard.users', [
            'users' => User::query()->latest()->paginate(10),
        ]);
    }

    /**
     * Ensure the authenticated user has the required role.
     */
    protected function ensureRole(Request $request, UserRole $requiredRole): ?RedirectResponse
    {
        /** @var User|null $user */
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->role === $requiredRole) {
            return null;
        }

        $routeName = $user->dashboardRoute();

        if (Route::has($routeName)) {
            return redirect()->route($routeName);
        }

        return redirect('/login');
    }
}
