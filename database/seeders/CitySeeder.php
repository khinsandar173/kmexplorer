<?php

namespace Database\Seeders;

use App\Enums\Country;
use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            ['city_name' => 'Yangon', 'country' => Country::MYANMAR, 'has_airport' => true],
            ['city_name' => 'Bagan', 'country' => Country::MYANMAR, 'has_airport' => false],
            ['city_name' => 'Mandalay', 'country' => Country::MYANMAR, 'has_airport' => true],
            ['city_name' => 'Inle Lake', 'country' => Country::MYANMAR, 'has_airport' => false],
            ['city_name' => 'Naypyidaw', 'country' => Country::MYANMAR, 'has_airport' => true],
            ['city_name' => 'Thandwe', 'country' => Country::MYANMAR, 'has_airport' => true],
            ['city_name' => 'Kyaikto', 'country' => Country::MYANMAR, 'has_airport' => false],
            ['city_name' => 'Seoul', 'country' => Country::KOREA, 'has_airport' => true],
            ['city_name' => 'Busan', 'country' => Country::KOREA, 'has_airport' => true],
            ['city_name' => 'Gyeongju', 'country' => Country::KOREA, 'has_airport' => false],
            ['city_name' => 'Jeju', 'country' => Country::KOREA, 'has_airport' => true],
            ['city_name' => 'Incheon', 'country' => Country::KOREA, 'has_airport' => true],
        ];

        foreach ($cities as $city) {
            City::query()->updateOrCreate(
                [
                    'city_name' => $city['city_name'],
                    'country' => $city['country'],
                ],
                ['has_airport' => $city['has_airport']]
            );
        }
    }
}
