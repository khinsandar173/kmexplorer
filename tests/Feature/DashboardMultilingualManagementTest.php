<?php

use App\Enums\Country;
use App\Models\City;
use App\Models\Place;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin can create and update destination with dashboard multilingual translations', function () {
    $admin = User::factory()->admin()->create();
    $city = City::query()->create([
        'city_name' => 'Taunggyi',
        'country' => Country::MYANMAR,
        'has_airport' => true,
    ]);

    // 1. Create a new place with translations in MY and KO
    $this->actingAs($admin)
        ->post(route('admin.places.store'), [
            'place_name' => 'Kakku Pagodas',
            'slug' => 'kakku-pagodas',
            'country' => 'Myanmar',
            'city_id' => $city->id,
            'description' => 'A collection of over 2000 ancient stupas in Shan State.',
            'featured_food' => 'Shan Tofu Nway',
            'food_info' => 'Famous for warm tofu broth.',
            'weather_info' => 'Pleasant and cool year round.',
            'culture_info' => 'Pa-O cultural heritage.',
            'translations' => [
                'my' => [
                    'place_name' => 'ကက္ကူစေတီတော်များ',
                    'featured_food' => 'ရှမ်းတို့ဟူးနွေး',
                    'description' => 'ရှမ်းပြည်နယ်ရှိ ရှေးဟောင်း စေတီပေါင်း ၂၀၀၀ ကျော် တည်ရှိသော သမိုင်းဝင်နေရာ။',
                    'food_info' => 'ပူပူနွေးနွေး တို့ဟူးနွေး နာမည်ကြီးသည်။',
                    'weather_info' => 'တစ်နှစ်ပတ်လုံး အေးမြသာယာသည်။',
                    'culture_info' => 'ပအိုဝ်းတိုင်းရင်းသားတို့၏ ရိုးရာယဉ်ကျေးမှု အမွေအနှစ်။',
                ],
                'ko' => [
                    'place_name' => '카쿠 파고다',
                    'featured_food' => '샨 또후 느웨',
                    'description' => '샨 주에 위치한 2,000개 이상의 고대 불탑 유적지.',
                    'food_info' => '따뜻한 샨 두부 수프가 유명합니다.',
                    'weather_info' => '연중 온화하고 시원합니다.',
                    'culture_info' => '파오 족의 전통 문화 유산.',
                ],
            ],
        ])
        ->assertRedirect(route('admin.places.index'))
        ->assertSessionHas('success');

    $place = Place::query()->where('slug', 'kakku-pagodas')->firstOrFail();

    // 2. English (default) returns canonical DB column
    app()->setLocale('en');
    expect($place->fresh()->place_name)->toBe('Kakku Pagodas')
        ->and($place->fresh()->featured_food)->toBe('Shan Tofu Nway')
        ->and($place->fresh()->description)->toBe('A collection of over 2000 ancient stupas in Shan State.');

    // 3. Myanmar locale returns the database-stored translation
    app()->setLocale('my');
    expect($place->fresh()->place_name)->toBe('ကက္ကူစေတီတော်များ')
        ->and($place->fresh()->featured_food)->toBe('ရှမ်းတို့ဟူးနွေး')
        ->and($place->fresh()->description)->toBe('ရှမ်းပြည်နယ်ရှိ ရှေးဟောင်း စေတီပေါင်း ၂၀၀၀ ကျော် တည်ရှိသော သမိုင်းဝင်နေရာ။');

    // Verify public show page in Myanmar locale
    $this->withSession(['locale' => 'my'])
        ->get(route('places.show', $place))
        ->assertOk()
        ->assertSee('ကက္ကူစေတီတော်များ')
        ->assertSee('ရှမ်းတို့ဟူးနွေး');

    // 4. Korean locale returns the database-stored translation
    app()->setLocale('ko');
    expect($place->fresh()->place_name)->toBe('카쿠 파고다')
        ->and($place->fresh()->featured_food)->toBe('샨 또후 느웨')
        ->and($place->fresh()->description)->toBe('샨 주에 위치한 2,000개 이상의 고대 불탑 유적지.');

    $this->withSession(['locale' => 'ko'])
        ->get(route('places.show', $place))
        ->assertOk()
        ->assertSee('카쿠 파고다')
        ->assertSee('샨 또후 느웨');

    // 5. Admin updates the translation
    app()->setLocale('en');
    $this->actingAs($admin)
        ->put(route('admin.places.update', $place), [
            'place_name' => 'Kakku Pagodas',
            'country' => 'Myanmar',
            'city_id' => $city->id,
            'description' => 'A collection of over 2000 ancient stupas in Shan State.',
            'featured_food' => 'Shan Tofu Nway',
            'translations' => [
                'my' => [
                    'place_name' => 'ကက္ကူ ရှေးဟောင်း စေတီတော်များ',
                    'featured_food' => 'ရှမ်းတို့ဟူးနွေး နှင့် ရှမ်းခေါက်ဆွဲ',
                    'description' => 'ရှမ်းပြည်နယ်ရှိ အလွန်ထင်ရှားသော စေတီစုကြီး။',
                ],
                'ko' => [
                    'place_name' => '카쿠 고대 불탑군',
                    'featured_food' => '샨 국수와 또후',
                    'description' => '샨 주의 신비로운 불탑군 유적지.',
                ],
            ],
        ])
        ->assertRedirect(route('admin.places.index'))
        ->assertSessionHas('success');

    app()->setLocale('my');
    expect($place->fresh()->place_name)->toBe('ကက္ကူ ရှေးဟောင်း စေတီတော်များ')
        ->and($place->fresh()->featured_food)->toBe('ရှမ်းတို့ဟူးနွေး နှင့် ရှမ်းခေါက်ဆွဲ');
});

test('admin can create tour with multilingual translations and view it publicly', function () {
    $admin = User::factory()->admin()->create();
    $city = City::query()->create([
        'city_name' => 'Bagan',
        'country' => Country::MYANMAR,
        'has_airport' => true,
    ]);
    $place = Place::query()->create([
        'city_id' => $city->id,
        'place_name' => 'Bagan Heritage Site',
        'slug' => 'bagan-heritage-site',
        'country' => Country::MYANMAR,
        'description' => 'Bagan temples.',
    ]);

    $this->actingAs($admin)
        ->post(route('admin.tours.store'), [
            'title' => 'Ancient Bagan Sunrise & Sunset Explorer',
            'slug' => 'bagan-sunrise-explorer',
            'description' => 'Experience the breathtaking sunrise over thousands of temples.',
            'duration_days' => 2,
            'price' => 120000,
            'max_guests' => 6,
            'is_published' => true,
            'stops' => [
                ['day_number' => 1, 'place_id' => $place->id],
            ],
            'translations' => [
                'my' => [
                    'title' => 'ပုဂံ ရှေးဟောင်း နေထွက်နေဝင် အလှရှုခင်း ခရီးစဉ်',
                    'description' => 'ထောင်ပေါင်းများစွာသော ရှေးဟောင်းစေတီများအပေါ် နေထွက်ချိန်အလှကို ခံစားကြည့်ရှုနိုင်မည့် ခရီးစဉ်။',
                ],
                'ko' => [
                    'title' => '바간 고대 사원 일출 & 일몰 탐방 투어',
                    'description' => '수천 개의 고대 불탑 위로 떠오르는 일출을 감상하는 특별한 여행.',
                ],
            ],
        ])
        ->assertRedirect(route('admin.tours.index'))
        ->assertSessionHas('success');

    $tour = Tour::query()->where('slug', 'bagan-sunrise-explorer')->firstOrFail();

    app()->setLocale('my');
    expect($tour->fresh()->title)->toBe('ပုဂံ ရှေးဟောင်း နေထွက်နေဝင် အလှရှုခင်း ခရီးစဉ်')
        ->and($tour->fresh()->description)->toBe('ထောင်ပေါင်းများစွာသော ရှေးဟောင်းစေတီများအပေါ် နေထွက်ချိန်အလှကို ခံစားကြည့်ရှုနိုင်မည့် ခရီးစဉ်။');

    $this->withSession(['locale' => 'my'])
        ->get(route('tours.show', $tour))
        ->assertOk()
        ->assertSee('ပုဂံ ရှေးဟောင်း နေထွက်နေဝင် အလှရှုခင်း ခရီးစဉ်');

    app()->setLocale('ko');
    expect($tour->fresh()->title)->toBe('바간 고대 사원 일출 & 일몰 탐방 투어');

    $this->withSession(['locale' => 'ko'])
        ->get(route('tours.show', $tour))
        ->assertOk()
        ->assertSee('바간 고대 사원 일출 & 일몰 탐방 투어');
});

test('public places search finds dynamically translated dashboard places and deleting cleans orphan translations', function () {
    $admin = User::factory()->admin()->create();
    $city = City::query()->create([
        'city_name' => 'Pyin Oo Lwin',
        'country' => Country::MYANMAR,
        'has_airport' => false,
    ]);

    $this->actingAs($admin)
        ->post(route('admin.places.store'), [
            'place_name' => 'Kandawgyi Botanical Gardens',
            'slug' => 'kandawgyi-botanical-gardens',
            'country' => 'Myanmar',
            'city_id' => $city->id,
            'description' => 'Cool hill-station botanical park.',
            'translations' => [
                'my' => ['place_name' => 'ပြင်ဦးလွင် ကန်တော်ကြီးဥယျာဉ်'],
                'ko' => ['place_name' => '삔우린 깐도지 식물원'],
            ],
        ])
        ->assertRedirect(route('admin.places.index'));

    $place = Place::query()->where('slug', 'kandawgyi-botanical-gardens')->firstOrFail();

    // Search in Myanmar
    $this->withSession(['locale' => 'my'])
        ->get(route('places.index', ['q' => 'ပြင်ဦးလွင်']))
        ->assertOk()
        ->assertSee('ပြင်ဦးလွင် ကန်တော်ကြီးဥယျာဉ်');

    // Search in Korean
    $this->withSession(['locale' => 'ko'])
        ->get(route('places.index', ['q' => '식물원']))
        ->assertOk()
        ->assertSee('삔우린 깐도지 식물원');

    expect(\App\Models\ContentTranslation::query()->where('translatable_id', $place->id)->count())->toBe(2);

    // Deleting place removes its polymorphic translations
    $place->delete();

    expect(\App\Models\ContentTranslation::query()->where('translatable_id', $place->id)->count())->toBe(0);
});

test('comparison climate info supports dynamic dashboard translations and admin dashboard localizes', function () {
    $admin = User::factory()->admin()->create();
    $category = \App\Models\Category::query()->create([
        'category_name' => 'Nature',
        'category_slug' => 'nature-custom',
        'icon' => 'bi-tree',
    ]);
    $mmCity = City::query()->create(['city_name' => 'Kalaw', 'country' => Country::MYANMAR, 'has_airport' => false]);
    $krCity = City::query()->create(['city_name' => 'Gangneung', 'country' => Country::KOREA, 'has_airport' => false]);
    $mmPlace = Place::query()->create(['city_id' => $mmCity->id, 'country' => Country::MYANMAR, 'place_name' => 'Kalaw Pine Hills', 'slug' => 'kalaw-pine-hills']);
    $krPlace = Place::query()->create(['city_id' => $krCity->id, 'country' => Country::KOREA, 'place_name' => 'Seoraksan Trails', 'slug' => 'seoraksan-trails']);

    $this->actingAs($admin)
        ->post(route('admin.comparisons.store'), [
            'category_id' => $category->id,
            'place_a_id' => $mmPlace->id,
            'place_b_id' => $krPlace->id,
            'comparison_title' => 'Kalaw vs Seoraksan',
            'similarity_reason' => 'Both offer misty mountain trekking.',
            'climate_a_summary' => 'Cool hill climate.',
            'climate_a_season' => 'Nov to Feb',
            'climate_b_summary' => 'Crisp alpine seasons.',
            'climate_b_season' => 'Oct to Nov',
            'translations' => [
                'my' => [
                    'comparison_title' => 'ကလော နှင့် ဆောရတ်ဆန်',
                    'climate_a_summary' => 'အေးမြသော တောင်ပေါ်ရာသီဥတု။',
                    'climate_a_season' => 'နိုဝင်ဘာ မှ ဖေဖော်ဝါရီ',
                    'climate_b_summary' => 'လန်းဆန်းသော တောင်တန်းရာသီဥတု။',
                    'climate_b_season' => 'အောက်တိုဘာ မှ နိုဝင်ဘာ',
                ],
                'ko' => [
                    'comparison_title' => '깔로 vs 설악산',
                    'climate_a_summary' => '시원한 고원 기후입니다.',
                    'climate_a_season' => '11월~2월',
                    'climate_b_summary' => '청량한 산악 기후입니다.',
                    'climate_b_season' => '10월~11월',
                ],
            ],
        ])
        ->assertRedirect(route('admin.comparisons.index'));

    $comparison = \App\Models\PlaceComparison::query()->firstOrFail();

    app()->setLocale('my');
    $climateMy = $comparison->fresh()->climate_info;
    expect($climateMy['a']['summary'])->toBe('အေးမြသော တောင်ပေါ်ရာသီဥတု။')
        ->and($climateMy['b']['best_season'])->toBe('အောက်တိုဘာ မှ နိုဝင်ဘာ');

    app()->setLocale('ko');
    $climateKo = $comparison->fresh()->climate_info;
    expect($climateKo['a']['summary'])->toBe('시원한 고원 기후입니다.')
        ->and($climateKo['b']['best_season'])->toBe('10월~11월');

    // Admin dashboard renders localized headings in MY and KO
    $this->actingAs($admin)
        ->withSession(['locale' => 'my'])
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('ကတ်တလောက် အကျဉ်းချုပ်')
        ->assertSee('သုံးသပ်ချက်များ');

    $this->actingAs($admin)
        ->withSession(['locale' => 'ko'])
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('카탈로그 요약')
        ->assertSee('리뷰 관리');
});
