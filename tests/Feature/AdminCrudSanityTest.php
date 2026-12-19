<?php

use App\Models\Category;
use App\Models\City;
use App\Models\Place;
use App\Models\PlaceComparison;
use App\Models\Tour;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin can open all admin crud index, create, and edit views without error', function () {
    $this->seed(DatabaseSeeder::class);
    $admin = User::query()->where('email', 'admin@kmexplorer.com')->firstOrFail();

    // 1. Dashboard & User list
    $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    $this->actingAs($admin)->get(route('admin.users'))->assertOk();

    // 2. Places CRUD
    $this->actingAs($admin)->get(route('admin.places.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.places.create'))->assertOk()->assertSee('translations[my][place_name]', false);
    $place = Place::query()->firstOrFail();
    $this->actingAs($admin)->get(route('admin.places.edit', $place))->assertOk()->assertSee('translations[my][place_name]', false);

    // 3. Cities CRUD
    $this->actingAs($admin)->get(route('admin.cities.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.cities.create'))->assertOk()->assertSee('translations[my][city_name]', false);
    $city = City::query()->firstOrFail();
    $this->actingAs($admin)->get(route('admin.cities.edit', $city))->assertOk()->assertSee('translations[my][city_name]', false);

    // 4. Categories CRUD
    $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.categories.create'))->assertOk()->assertSee('translations[my][category_name]', false);
    $category = Category::query()->firstOrFail();
    $this->actingAs($admin)->get(route('admin.categories.edit', $category))->assertOk()->assertSee('translations[my][category_name]', false);

    // 5. Comparisons CRUD
    $this->actingAs($admin)->get(route('admin.comparisons.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.comparisons.create'))->assertOk()
        ->assertSee('translations[my][comparison_title]', false)
        ->assertSee('translations[my][climate_a_summary]', false);
    $comparison = PlaceComparison::query()->firstOrFail();
    $this->actingAs($admin)->get(route('admin.comparisons.edit', $comparison))->assertOk()
        ->assertSee('translations[my][comparison_title]', false)
        ->assertSee('translations[my][climate_a_summary]', false);

    // 6. Tours CRUD
    $this->actingAs($admin)->get(route('admin.tours.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.tours.create'))->assertOk()->assertSee('translations[my][title]', false);
    $tour = Tour::query()->firstOrFail();
    $this->actingAs($admin)->get(route('admin.tours.edit', $tour))->assertOk()->assertSee('translations[my][title]', false);

    // 7. Bookings, Reviews, Contact Messages & AI Settings
    $this->actingAs($admin)->get(route('admin.bookings.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.reviews.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.contact-messages.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.ai-settings.index'))->assertOk()->assertSee('gpt-4o');
});
