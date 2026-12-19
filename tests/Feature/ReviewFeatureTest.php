<?php

use App\Enums\Country;
use App\Models\City;
use App\Models\Place;
use App\Models\Review;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makePlaceAndTour(): array
{
    $city = City::query()->create([
        'city_name' => 'Bagan',
        'country' => Country::MYANMAR,
        'has_airport' => true,
    ]);

    $place = Place::query()->create([
        'city_id' => $city->id,
        'country' => Country::MYANMAR,
        'place_name' => 'Old Bagan Temples',
        'slug' => 'old-bagan-temples',
        'description' => 'Ancient temple plains.',
    ]);

    $tour = Tour::query()->create([
        'place_id' => $place->id,
        'title' => 'Bagan Sunrise Heritage Day',
        'slug' => 'bagan-sunrise-heritage-day',
        'description' => 'Full-day curated temple tour.',
        'duration_days' => 1,
        'price' => 85000,
        'max_guests' => 6,
        'is_published' => true,
    ]);

    return [$place, $tour];
}

test('guests can view reviews section and sign in prompt but cannot submit reviews', function () {
    [$place, $tour] = makePlaceAndTour();

    $this->get(route('places.show', $place))
        ->assertOk()
        ->assertSee('Ratings &amp; Reviews', false)
        ->assertSee('Sign in to write a review');

    $this->post(route('reviews.places.store', $place), [
        'rating' => 5,
        'comment' => 'Wonderful temples and unforgettable sunrise view.',
    ])->assertRedirect(route('login'));

    $this->post(route('reviews.tours.store', $tour), [
        'rating' => 5,
        'comment' => 'Great itinerary and friendly local guide.',
    ])->assertRedirect(route('login'));

    expect(Review::query()->count())->toBe(0);
});

test('authenticated user can rate and review a place and update their existing review', function () {
    [$place] = makePlaceAndTour();
    $user = User::factory()->create(['name' => 'Aung Min']);
    $otherUser = User::factory()->create(['name' => 'Ji-hoon']);

    $this->actingAs($user)
        ->post(route('reviews.places.store', $place), [
            'rating' => 5,
            'title' => 'Golden sunrise',
            'comment' => 'Watching the sunrise over the ancient stupas was unforgettable.',
        ])
        ->assertRedirect(route('places.show', $place).'#reviews')
        ->assertSessionHas('success');

    expect($place->reviews()->count())->toBe(1)
        ->and($place->averageRating())->toBe(5.0);

    // Updating existing review does not create a duplicate
    $this->actingAs($user)
        ->post(route('reviews.places.store', $place), [
            'rating' => 4,
            'title' => 'Great but dusty roads',
            'comment' => 'Still magical at dawn, just bring sunglasses for e-bike rides.',
        ])
        ->assertRedirect(route('places.show', $place).'#reviews')
        ->assertSessionHas('success');

    // Second user adds a 5-star review -> average becomes 4.5
    $this->actingAs($otherUser)
        ->post(route('reviews.places.store', $place), [
            'rating' => 5,
            'comment' => 'Loved the calm morning atmosphere and traditional lacquerware.',
        ])
        ->assertRedirect(route('places.show', $place).'#reviews');

    expect($place->fresh()->reviewsCount())->toBe(2)
        ->and($place->fresh()->averageRating())->toBe(4.5);

    $this->get(route('places.show', $place))
        ->assertOk()
        ->assertSee('4.5')
        ->assertSee('Great but dusty roads')
        ->assertSee('Aung Min')
        ->assertSee('Ji-hoon');

    $this->get(route('places.index'))
        ->assertOk()
        ->assertSee('4.5 (2)');
});

test('authenticated user can review a published tour but not an unpublished tour', function () {
    [$place, $tour] = makePlaceAndTour();
    $user = User::factory()->create();

    $draftTour = Tour::query()->create([
        'place_id' => $place->id,
        'title' => 'Draft Hidden Tour',
        'slug' => 'draft-hidden-tour',
        'description' => 'Not published yet.',
        'duration_days' => 1,
        'price' => 50000,
        'max_guests' => 4,
        'is_published' => false,
    ]);

    $this->actingAs($user)
        ->post(route('reviews.tours.store', $tour), [
            'rating' => 5,
            'title' => 'Well paced day trip',
            'comment' => 'Everything ran smoothly and the local lunch stop was delicious.',
        ])
        ->assertRedirect(route('tours.show', $tour).'#reviews')
        ->assertSessionHas('success');

    $this->get(route('tours.show', $tour))
        ->assertOk()
        ->assertSee('5.0')
        ->assertSee('Well paced day trip');

    $this->actingAs($user)
        ->post(route('reviews.tours.store', $draftTour), [
            'rating' => 5,
            'comment' => 'Trying to review an unpublished draft tour package.',
        ])
        ->assertNotFound();
});

test('review validation rejects invalid rating and short comment', function () {
    [$place] = makePlaceAndTour();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('places.show', $place))
        ->post(route('reviews.places.store', $place), [
            'rating' => 6,
            'comment' => 'Too short',
        ])
        ->assertRedirect(route('places.show', $place))
        ->assertSessionHasErrors(['rating', 'comment']);

    expect(Review::query()->count())->toBe(0);
});

test('user can delete own review but cannot delete another users review and admin can moderate', function () {
    [$place] = makePlaceAndTour();
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $admin = User::factory()->admin()->create();

    $review = $place->reviews()->create([
        'user_id' => $owner->id,
        'rating' => 4,
        'title' => 'Nice visit',
        'comment' => 'Very peaceful temples and welcoming locals everywhere.',
    ]);

    // Other user gets 403
    $this->actingAs($other)
        ->delete(route('reviews.destroy', $review))
        ->assertForbidden();

    // Regular user cannot open admin reviews page
    $this->actingAs($other)
        ->get(route('admin.reviews.index'))
        ->assertRedirect(route('user.dashboard'));

    // Admin can view and filter reviews page
    $this->actingAs($admin)
        ->get(route('admin.reviews.index', ['type' => 'place', 'rating' => 4]))
        ->assertOk()
        ->assertSee('Nice visit');

    // Owner deletes their own review
    $this->actingAs($owner)
        ->delete(route('reviews.destroy', $review))
        ->assertRedirect(route('places.show', $place).'#reviews');

    expect(Review::query()->count())->toBe(0);

    // Admin can delete any review via moderation panel
    $secondReview = $place->reviews()->create([
        'user_id' => $other->id,
        'rating' => 2,
        'comment' => 'Posting a review that an admin will later remove.',
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.reviews.destroy', $secondReview))
        ->assertRedirect(route('admin.reviews.index'))
        ->assertSessionHas('success');

    expect(Review::query()->count())->toBe(0);
});

test('deleting a place or tour removes its polymorphic reviews and reviews render in myanmar and korean', function () {
    [$place, $tour] = makePlaceAndTour();
    $user = User::factory()->create();

    $place->reviews()->create([
        'user_id' => $user->id,
        'rating' => 5,
        'comment' => 'Truly memorable heritage experience across the plains.',
    ]);

    $tour->reviews()->create([
        'user_id' => $user->id,
        'rating' => 5,
        'comment' => 'Smoothly organized day trip with insightful cultural notes.',
    ]);

    $this->withSession(['locale' => 'my'])
        ->get(route('places.show', $place))
        ->assertOk()
        ->assertSee('အဆင့်သတ်မှတ်ချက်နှင့် သုံးသပ်ချက်များ');

    $this->withSession(['locale' => 'ko'])
        ->get(route('places.show', $place))
        ->assertOk()
        ->assertSee('평점 및 리뷰');

    $tour->delete();
    expect(Review::query()->count())->toBe(1);

    $place->delete();
    expect(Review::query()->count())->toBe(0);
});
