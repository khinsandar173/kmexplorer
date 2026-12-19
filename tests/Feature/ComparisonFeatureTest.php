<?php

use App\Enums\Country;
use App\Models\Category;
use App\Models\City;
use App\Models\Place;
use App\Models\PlaceComparison;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('welcome page links to the public comparison page', function () {
    $response = $this->get(route('welcome'));

    $response->assertOk();
    $response->assertSee(route('compare.index'), false);
});

test('compare page shows all category comparisons for a selected place pair', function () {
    $yangon = City::query()->create([
        'city_name' => 'Yangon',
        'country' => Country::MYANMAR,
        'has_airport' => true,
    ]);

    $seoul = City::query()->create([
        'city_name' => 'Seoul',
        'country' => Country::KOREA,
        'has_airport' => true,
    ]);

    $myanmarPlace = Place::query()->create([
        'city_id' => $yangon->id,
        'country' => Country::MYANMAR,
        'place_name' => 'Shwedagon Pagoda',
        'slug' => 'shwedagon-pagoda',
    ]);

    $koreaPlace = Place::query()->create([
        'city_id' => $seoul->id,
        'country' => Country::KOREA,
        'place_name' => 'Gyeongbokgung Palace',
        'slug' => 'gyeongbokgung-palace',
    ]);

    $historyCategory = Category::query()->create([
        'category_name' => 'Historical Heritage',
        'category_slug' => 'historical-heritage',
    ]);

    $cultureCategory = Category::query()->create([
        'category_name' => 'Spiritual & Cultural',
        'category_slug' => 'spiritual-cultural',
    ]);

    PlaceComparison::query()->create([
        'category_id' => $historyCategory->id,
        'place_a_id' => $myanmarPlace->id,
        'place_b_id' => $koreaPlace->id,
        'comparison_title' => 'Royal Landmarks',
        'similarity_reason' => 'Both destinations carry national historical identity.',
        'climate_info' => [
            'myanmar' => ['summary' => 'Hot and tropical', 'best_season' => 'November'],
            'korea' => ['summary' => 'Four seasons', 'best_season' => 'October'],
        ],
    ]);

    PlaceComparison::query()->create([
        'category_id' => $cultureCategory->id,
        'place_a_id' => $myanmarPlace->id,
        'place_b_id' => $koreaPlace->id,
        'comparison_title' => 'Ceremonial Traditions',
        'similarity_reason' => 'Both places remain active cultural symbols today.',
    ]);

    $this->get(route('compare.index', [
        'place_a_id' => $koreaPlace->id,
        'place_b_id' => $myanmarPlace->id,
    ]))->assertRedirect(route('compare.pair', [$koreaPlace, $myanmarPlace]));

    $response = $this->get(route('compare.pair', [$koreaPlace, $myanmarPlace]));

    $response->assertOk();
    $response->assertSee('Royal Landmarks');
    $response->assertSee('Ceremonial Traditions');
    $response->assertSee('Historical Heritage');
    $response->assertSee('Spiritual &amp; Cultural', false);
    $response->assertSee('2 written comparisons for this destination pair.');
    $response->assertSee('Hot and tropical');
    $response->assertSee('Four seasons');
    $response->assertSee('Shwedagon Pagoda');
    $response->assertSee('Gyeongbokgung Palace');
});

test('any two places can be compared without a written pairing', function () {
    $yangon = City::query()->create([
        'city_name' => 'Yangon',
        'country' => Country::MYANMAR,
        'has_airport' => true,
    ]);

    $bagan = City::query()->create([
        'city_name' => 'Bagan',
        'country' => Country::MYANMAR,
        'has_airport' => true,
    ]);

    $shwedagon = Place::query()->create([
        'city_id' => $yangon->id,
        'country' => Country::MYANMAR,
        'place_name' => 'Shwedagon Pagoda',
        'slug' => 'shwedagon-pagoda',
        'food_info' => 'Mohinga nearby',
        'weather_info' => 'Warm and humid',
    ]);

    $baganPlace = Place::query()->create([
        'city_id' => $bagan->id,
        'country' => Country::MYANMAR,
        'place_name' => 'Bagan Temple Plains',
        'slug' => 'bagan-temple-plains',
        'food_info' => 'Palm sugar snacks',
        'weather_info' => 'Hot dry plains',
    ]);

    $this->get(route('compare.pair', [$shwedagon, $baganPlace]))
        ->assertOk()
        ->assertSee('Shwedagon Pagoda')
        ->assertSee('Bagan Temple Plains')
        ->assertSee('Mohinga nearby')
        ->assertSee('Hot dry plains')
        ->assertSee('Editorial notes for this pair are not written yet.')
        ->assertSee('id="place_a_id"', false)
        ->assertSee('id="place_b_id"', false)
        ->assertSee('value="'.$shwedagon->id.'" selected', false)
        ->assertSee('value="'.$baganPlace->id.'" selected', false);
});

test('places compare request sends the form token with the session cookie', function () {
    $city = City::query()->create([
        'city_name' => 'Yangon',
        'country' => Country::MYANMAR,
        'has_airport' => true,
    ]);

    $place = Place::query()->create([
        'city_id' => $city->id,
        'country' => Country::MYANMAR,
        'place_name' => 'Shwedagon Pagoda',
        'slug' => 'shwedagon-pagoda',
    ]);

    $this->get(route('places.index'))
        ->assertOk()
        ->assertSee("body.set('_token', token)", false)
        ->assertSee("credentials: 'same-origin'", false);

    $this->post(route('compare.add', $place), [
        '_token' => session()->token(),
    ], [
        'Accept' => 'application/json',
        'X-Requested-With' => 'XMLHttpRequest',
    ])->assertOk()
        ->assertJsonPath('status', 'success');
});
