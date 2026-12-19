<?php

use App\Enums\Country;
use App\Models\City;
use App\Models\Place;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin dashboard shows live catalogue data instead of bookings', function () {
    $admin = User::factory()->admin()->create();
    $yangon = City::query()->create([
        'city_name' => 'Yangon',
        'country' => Country::MYANMAR,
        'has_airport' => true,
    ]);
    Place::query()->create([
        'city_id' => $yangon->id,
        'country' => Country::MYANMAR,
        'place_name' => 'Shwedagon Pagoda',
        'slug' => 'shwedagon-pagoda',
        'featured_food' => 'Mohinga',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Shwedagon Pagoda')
        ->assertSee('Mohinga')
        ->assertSee('Tour packages')
        ->assertDontSee('Active Tours')
        ->assertDontSee('BK-99281');
});

test('user dashboard links to destinations and compare', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('user.dashboard'))
        ->assertOk()
        ->assertSee('Destinations')
        ->assertSee('Compare')
        ->assertSee('Tour packages')
        ->assertSee('My bookings')
        ->assertDontSee('BK-99281');
});
