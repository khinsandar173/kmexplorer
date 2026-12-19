<?php

use App\Enums\Country;
use App\Models\City;
use App\Models\Place;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeCity(Country $country, string $name): City
{
    return City::query()->create([
        'city_name' => $name,
        'country' => $country,
        'has_airport' => true,
    ]);
}

test('destination details hero uses the admin main visual for that place', function () {
    $seoul = makeCity(Country::KOREA, 'Seoul');
    $place = Place::query()->create([
        'city_id' => $seoul->id,
        'country' => Country::KOREA,
        'place_name' => 'Gyeongbokgung Palace',
        'slug' => 'gyeongbokgung-palace',
        'description' => 'Seoul palace complex.',
        'thumbnail' => 'https://cdn.example.com/korea-palace.jpg',
    ]);

    $this->get(route('places.show', $place))
        ->assertOk()
        ->assertSee('https://cdn.example.com/korea-palace.jpg', false)
        ->assertDontSee('assets/images/hero/destination-mv.png', false);
});

test('destination list hero uses a korea place image when korea is filtered', function () {
    $yangon = makeCity(Country::MYANMAR, 'Yangon');
    $seoul = makeCity(Country::KOREA, 'Seoul');

    Place::query()->create([
        'city_id' => $yangon->id,
        'country' => Country::MYANMAR,
        'place_name' => 'Shwedagon Pagoda',
        'slug' => 'shwedagon-pagoda',
        'thumbnail' => 'https://cdn.example.com/myanmar-pagoda.jpg',
    ]);

    Place::query()->create([
        'city_id' => $seoul->id,
        'country' => Country::KOREA,
        'place_name' => 'Gyeongbokgung Palace',
        'slug' => 'gyeongbokgung-palace',
        'thumbnail' => 'https://cdn.example.com/korea-palace.jpg',
    ]);

    $this->get(route('places.index', ['country' => 'Korea']))
        ->assertOk()
        ->assertSee('https://cdn.example.com/korea-palace.jpg', false)
        ->assertDontSee('https://cdn.example.com/myanmar-pagoda.jpg', false);
});

test('destination details highlight the signature dish above other food notes', function () {
    $yangon = makeCity(Country::MYANMAR, 'Yangon');
    $place = Place::query()->create([
        'city_id' => $yangon->id,
        'country' => Country::MYANMAR,
        'place_name' => 'Shwedagon Pagoda',
        'slug' => 'shwedagon-pagoda',
        'food_info' => 'Nearby stalls also serve tea leaf salad.',
        'featured_food' => 'Mohinga',
    ]);

    $this->get(route('places.show', $place))
        ->assertOk()
        ->assertSee('places-signature-spotlight', false)
        ->assertSee('Culinary Highlight')
        ->assertSee('Must-Try Local Specialty')
        ->assertSee('Signature dish')
        ->assertSee('Mohinga')
        ->assertSee('Nearby stalls also serve tea leaf salad.');

    $this->get(route('places.index'))
        ->assertOk()
        ->assertSee('places-card__signature-spotlight', false)
        ->assertSee('Mohinga');
});
