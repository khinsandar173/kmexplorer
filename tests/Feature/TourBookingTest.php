<?php

use App\Enums\BookingStatus;
use App\Enums\Country;
use App\Models\Booking;
use App\Models\City;
use App\Models\Place;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makePlaceForTours(): Place
{
    $yangon = City::query()->create([
        'city_name' => 'Yangon',
        'country' => Country::MYANMAR,
        'has_airport' => true,
    ]);

    return Place::query()->create([
        'city_id' => $yangon->id,
        'country' => Country::MYANMAR,
        'place_name' => 'Shwedagon Pagoda',
        'slug' => 'shwedagon-pagoda',
        'description' => 'Yangon landmark.',
    ]);
}

function makePublishedTour(?Place $place = null, array $overrides = []): Tour
{
    $place ??= makePlaceForTours();

    return Tour::query()->create(array_merge([
        'place_id' => $place->id,
        'title' => 'Shwedagon sunrise walk',
        'slug' => 'shwedagon-sunrise-walk',
        'description' => 'An early terrace walk.',
        'duration_days' => 1,
        'price' => 35000,
        'max_guests' => 6,
        'is_published' => true,
    ], $overrides));
}

test('guests can browse published tours but cannot submit a booking', function () {
    $tour = makePublishedTour();

    $this->get(route('tours.index'))
        ->assertOk()
        ->assertSee('Shwedagon sunrise walk');

    $this->get(route('tours.show', $tour))
        ->assertOk()
        ->assertSee('Sign in to book');

    $this->post(route('bookings.store', $tour), [
        'travel_date' => now()->addWeek()->toDateString(),
        'guests' => 2,
    ])->assertRedirect(route('login'));

    expect(Booking::query()->count())->toBe(0);
});

test('unpublished tours stay off the public catalogue', function () {
    $tour = makePublishedTour(overrides: [
        'title' => 'Hidden draft package',
        'slug' => 'hidden-draft-package',
        'is_published' => false,
    ]);

    $this->get(route('tours.index'))->assertOk()->assertDontSee('Hidden draft package');
    $this->get(route('tours.show', $tour))->assertNotFound();
});

test('a signed-in user can submit a pending booking', function () {
    $user = User::factory()->create();
    $tour = makePublishedTour();

    $this->actingAs($user)
        ->post(route('bookings.store', $tour), [
            'travel_date' => now()->addWeek()->toDateString(),
            'guests' => 2,
            'notes' => 'Early start please',
        ])
        ->assertRedirect(route('bookings.index'));

    $booking = Booking::query()->first();

    expect($booking)->not->toBeNull()
        ->and($booking->user_id)->toBe($user->id)
        ->and($booking->tour_id)->toBe($tour->id)
        ->and($booking->guests)->toBe(2)
        ->and((float) $booking->total_price)->toBe(70000.0)
        ->and($booking->status)->toBe(BookingStatus::PENDING);

    $this->actingAs($user)
        ->get(route('bookings.index'))
        ->assertOk()
        ->assertSee('Shwedagon sunrise walk')
        ->assertSee('Pending');
});

test('a booking cannot exceed the package guest limit', function () {
    $user = User::factory()->create();
    $tour = makePublishedTour();

    $this->actingAs($user)
        ->from(route('tours.show', $tour))
        ->post(route('bookings.store', $tour), [
            'travel_date' => now()->addWeek()->toDateString(),
            'guests' => 12,
        ])
        ->assertRedirect(route('tours.show', $tour))
        ->assertSessionHasErrors('guests');

    expect(Booking::query()->count())->toBe(0);
});

test('an admin can create a tour package for an existing destination', function () {
    $admin = User::factory()->admin()->create();
    $place = makePlaceForTours();

    $this->actingAs($admin)
        ->post(route('admin.tours.store'), [
            'title' => 'Yangon evening circuit',
            'description' => 'A paced evening walk.',
            'duration_days' => 1,
            'price' => 40000,
            'max_guests' => 8,
            'is_published' => 1,
            'stops' => [
                ['day_number' => 1, 'place_id' => $place->id],
            ],
        ])
        ->assertRedirect(route('admin.tours.index'));

    $this->assertDatabaseHas('tours', [
        'title' => 'Yangon evening circuit',
        'place_id' => $place->id,
        'is_published' => 1,
    ]);

    $this->assertDatabaseHas('tour_stops', [
        'place_id' => $place->id,
        'day_number' => 1,
    ]);
});

test('an admin can create a same-country bundle itinerary', function () {
    $admin = User::factory()->admin()->create();
    $shwedagon = makePlaceForTours();
    $baganCity = City::query()->create([
        'city_name' => 'Bagan',
        'country' => Country::MYANMAR,
        'has_airport' => true,
    ]);
    $bagan = Place::query()->create([
        'city_id' => $baganCity->id,
        'country' => Country::MYANMAR,
        'place_name' => 'Bagan Temple Plains',
        'slug' => 'bagan-temple-plains',
        'description' => 'Temple plain.',
    ]);

    $this->actingAs($admin)
        ->post(route('admin.tours.store'), [
            'title' => 'Yangon to Bagan bundle',
            'description' => 'Two cities, two days.',
            'duration_days' => 2,
            'price' => 180000,
            'max_guests' => 6,
            'is_published' => 1,
            'stops' => [
                ['day_number' => 1, 'place_id' => $shwedagon->id],
                ['day_number' => 2, 'place_id' => $bagan->id],
            ],
        ])
        ->assertRedirect(route('admin.tours.index'));

    $tour = Tour::query()->where('slug', 'yangon-to-bagan-bundle')->first();

    expect($tour)->not->toBeNull()
        ->and($tour->place_id)->toBe($shwedagon->id)
        ->and($tour->isBundle())->toBeTrue();

    $this->get(route('tours.show', $tour))
        ->assertOk()
        ->assertSee('Yangon to Bagan bundle')
        ->assertSee('Day 1')
        ->assertSee('Bagan Temple Plains');
});

test('a bundle cannot mix Myanmar and Korea stops', function () {
    $admin = User::factory()->admin()->create();
    $myanmar = makePlaceForTours();
    $seoul = City::query()->create([
        'city_name' => 'Seoul',
        'country' => Country::KOREA,
        'has_airport' => true,
    ]);
    $korea = Place::query()->create([
        'city_id' => $seoul->id,
        'country' => Country::KOREA,
        'place_name' => 'Gyeongbokgung Palace',
        'slug' => 'gyeongbokgung-palace',
        'description' => 'Palace grounds.',
    ]);

    $this->actingAs($admin)
        ->from(route('admin.tours.create'))
        ->post(route('admin.tours.store'), [
            'title' => 'Cross-border mix',
            'duration_days' => 2,
            'price' => 100000,
            'max_guests' => 6,
            'stops' => [
                ['day_number' => 1, 'place_id' => $myanmar->id],
                ['day_number' => 2, 'place_id' => $korea->id],
            ],
        ])
        ->assertRedirect(route('admin.tours.create'))
        ->assertSessionHasErrors('stops');

    expect(Tour::query()->where('title', 'Cross-border mix')->exists())->toBeFalse();
});

test('a user can cancel their own pending booking but not another user or confirmed booking', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $tour = makePublishedTour();

    $booking = Booking::query()->create([
        'user_id' => $user->id,
        'tour_id' => $tour->id,
        'travel_date' => now()->addWeek()->toDateString(),
        'guests' => 2,
        'unit_price' => 35000,
        'total_price' => 70000,
        'status' => BookingStatus::PENDING,
    ]);

    $this->actingAs($otherUser)
        ->patch(route('bookings.cancel', $booking))
        ->assertForbidden();

    $this->actingAs($user)
        ->patch(route('bookings.cancel', $booking))
        ->assertRedirect(route('bookings.index'));

    expect($booking->fresh()->status)->toBe(BookingStatus::CANCELLED);

    $confirmed = Booking::query()->create([
        'user_id' => $user->id,
        'tour_id' => $tour->id,
        'travel_date' => now()->addWeeks(2)->toDateString(),
        'guests' => 1,
        'unit_price' => 35000,
        'total_price' => 35000,
        'status' => BookingStatus::CONFIRMED,
    ]);

    $this->actingAs($user)
        ->patch(route('bookings.cancel', $confirmed))
        ->assertUnprocessable();

    expect($confirmed->fresh()->status)->toBe(BookingStatus::CONFIRMED);
});

