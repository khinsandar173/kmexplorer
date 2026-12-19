<?php

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('about privacy and terms pages are public', function () {
    $this->get(route('about'))
        ->assertOk()
        ->assertSee('What this site is for')
        ->assertSee('How comparison works');

    $this->get(route('privacy'))
        ->assertOk()
        ->assertSee('What this thesis site keeps');

    $this->get(route('terms'))
        ->assertOk()
        ->assertSee('Booking requests');
});

test('public chrome follows the session locale', function () {
    $this->withSession(['locale' => 'my'])
        ->get(route('welcome'))
        ->assertOk()
        ->assertSee('နှိုင်းယှဉ်ရန် စတင်ပါ', false);

    $this->withSession(['locale' => 'ko'])
        ->get(route('about'))
        ->assertOk()
        ->assertSee('비교가 작동하는 방식', false);
});

test('the login remember label does not claim thirty days', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Remember me on this browser')
        ->assertDontSee('30 days');
});

test('database seeder refuses demo passwords in production', function () {
    $this->app['env'] = 'production';

    $seeder = new DatabaseSeeder;
    $seeder->setContainer(app());

    expect(fn () => $seeder->run())->toThrow(\RuntimeException::class);
    expect(\App\Models\User::query()->count())->toBe(0);
});

test('seeded catalog content translates into myanmar and korean and supports multilingual search', function () {
    $this->seed(DatabaseSeeder::class);

    $this->withSession(['locale' => 'my'])
        ->get(route('places.index'))
        ->assertOk()
        ->assertSee('ရွှေတိဂုံစေတီတော်', false)
        ->assertSee('ရန်ကုန်', false);

    $this->withSession(['locale' => 'my'])
        ->get(route('places.show', 'shwedagon-pagoda'))
        ->assertOk()
        ->assertSee('ရန်ကုန်မြို့၏ ဝိညာဉ်ရေးရာ ဗဟိုချက်နှင့် ရွှေရောင်အထင်ကရစေတီတော်ကြီးဖြစ်ပြီး', false)
        ->assertSee('ယုံကြည်ကိုးကွယ်မှုနှင့် နန်းတွင်းယဉ်ကျေးမှု၏ အမျိုးသားအထိမ်းအမှတ်များ', false);

    $this->withSession(['locale' => 'my'])
        ->get(route('tours.index'))
        ->assertOk()
        ->assertSee('ရွှေတိဂုံ အရုဏ်ဦး လမ်းလျှောက်ခရီးစဉ်', false);

    $this->withSession(['locale' => 'ko'])
        ->get(route('places.show', 'shwedagon-pagoda'))
        ->assertOk()
        ->assertSee('쉐다곤 파고다', false)
        ->assertSee('양곤', false)
        ->assertSee('도시의 신앙과 도시의 색채', false);

    $this->withSession(['locale' => 'my'])
        ->get(route('places.index', ['q' => 'ရွှေတိဂုံ']))
        ->assertOk()
        ->assertSee('ရွှေတိဂုံစေတီတော်', false)
        ->assertDontSee('ဟယ်အွန်းဒဲ ကမ်းခြေ', false);

    $this->withSession(['locale' => 'ko'])
        ->get(route('places.index', ['q' => '쉐다곤']))
        ->assertOk()
        ->assertSee('쉐다곤 파고다', false)
        ->assertDontSee('해운대 해수욕장', false);
});

