<?php

namespace Database\Seeders;

use App\Enums\Country;
use App\Models\City;
use App\Models\Place;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PlaceSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'place_name' => 'Shwedagon Pagoda',
                'country' => Country::MYANMAR,
                'city_name' => 'Yangon',
                'description' => 'A golden landmark and spiritual heart of Yangon, offering panoramic views and centuries of Buddhist heritage.',
                'food_info' => 'Nearby street stalls serve mohinga, tea leaf salad, and fresh tropical fruits.',
                'featured_food' => 'Mohinga',
                'weather_info' => 'Warm year-round with a rainy season from June to October.',
                'culture_info' => 'A sacred pilgrimage site where monks, devotees, and travelers gather at sunrise and sunset.',
                'latitude' => 16.798331,
                'longitude' => 96.149704,
            ],
            [
                'place_name' => 'Bagan Temple Plains',
                'country' => Country::MYANMAR,
                'city_name' => 'Bagan',
                'description' => 'Thousands of ancient temples spread across a dramatic plain, best explored at sunrise by balloon or bicycle.',
                'food_info' => 'Local curries, Shan noodles, and palm sugar sweets are common in nearby villages.',
                'featured_food' => 'Shan noodles',
                'weather_info' => 'Dry and sunny from November to February; hot from March to May.',
                'culture_info' => 'One of Southeast Asia\'s most important archaeological landscapes.',
                'latitude' => 21.171727,
                'longitude' => 94.858544,
            ],
            [
                'place_name' => 'Gyeongbokgung Palace',
                'country' => Country::KOREA,
                'city_name' => 'Seoul',
                'description' => 'Seoul\'s grand Joseon-era palace complex, framed by mountains and modern skyline.',
                'food_info' => 'Insadong and Gwangjang Market offer bibimbap, tteokbokki, and royal court-inspired dishes.',
                'featured_food' => 'Bibimbap',
                'weather_info' => 'Four distinct seasons with colorful springs and crisp autumns.',
                'culture_info' => 'Guards ceremonies, hanbok experiences, and royal architecture define the visit.',
                'latitude' => 37.579617,
                'longitude' => 126.977041,
            ],
            [
                'place_name' => 'Jeju Olle Trails',
                'country' => Country::KOREA,
                'city_name' => 'Jeju',
                'description' => 'Coastal walking routes through volcanic cliffs, emerald seas, and quiet fishing villages.',
                'food_info' => 'Fresh seafood, black pork, and hallabong citrus are island specialties.',
                'featured_food' => 'Jeju black pork',
                'weather_info' => 'Milder than mainland Korea; windy and occasionally rainy.',
                'culture_info' => 'Haenyeo diving culture and Jeju mythology enrich the landscape.',
                'latitude' => 33.361667,
                'longitude' => 126.529167,
            ],
            [
                'place_name' => 'Inle Lake',
                'country' => Country::MYANMAR,
                'city_name' => 'Inle Lake',
                'description' => 'A highland lake of stilt villages, floating gardens, and one-leg rowing fishermen in Shan State.',
                'food_info' => 'Lake-caught fish, tomato salads from floating farms, and Shan rice noodles.',
                'featured_food' => 'Lake-caught fish',
                'weather_info' => 'Cooler than the plains; misty mornings and a wet season from June to October.',
                'culture_info' => 'Intha lake culture, pagodas on the water, and artisan weaving workshops.',
                'latitude' => 20.559167,
                'longitude' => 96.909444,
            ],
            [
                'place_name' => 'Mandalay Royal Palace',
                'country' => Country::MYANMAR,
                'city_name' => 'Mandalay',
                'description' => 'The last royal seat of the Konbaung dynasty, set inside a moated square at the foot of Mandalay Hill.',
                'food_info' => 'Mandalay mont, tea shops, and Upper Myanmar pork and bean curries.',
                'featured_food' => 'Mandalay mont',
                'weather_info' => 'Hot and dry from March to May; more comfortable from November to February.',
                'culture_info' => 'Palace grounds, nearby monasteries, and the crafts of Myanmar’s last royal capital.',
                'latitude' => 21.986111,
                'longitude' => 96.095833,
            ],
            [
                'place_name' => 'Bulguksa Temple',
                'country' => Country::KOREA,
                'city_name' => 'Gyeongju',
                'description' => 'A UNESCO Silla-era temple on the wooded slopes outside Gyeongju, paired with the Seokguram grotto.',
                'food_info' => 'Temple-style vegetables, Gyeongju bread, and Hwangnam rice cakes in the old city.',
                'featured_food' => 'Hwangnam rice cake',
                'weather_info' => 'Four seasons; spring blossoms and autumn maple around the temple grounds.',
                'culture_info' => 'Buddhist stone pagodas, Silla royal history, and a living pilgrimage landscape.',
                'latitude' => 35.789722,
                'longitude' => 129.332222,
            ],
            [
                'place_name' => 'Gamcheon Culture Village',
                'country' => Country::KOREA,
                'city_name' => 'Busan',
                'description' => 'A hillside maze of painted houses overlooking Busan harbor, rebuilt from a postwar hillside settlement.',
                'food_info' => 'Harbor seafood, milmyeon, and cafe terraces with city views.',
                'featured_food' => 'Milmyeon',
                'weather_info' => 'Mild coastal climate; humid summers and relatively warm winters for Korea.',
                'culture_info' => 'Street art, community murals, and Busan’s working-port identity.',
                'latitude' => 35.097500,
                'longitude' => 129.017500,
            ],
            [
                'place_name' => 'Kyaiktiyo Golden Rock',
                'country' => Country::MYANMAR,
                'city_name' => 'Kyaikto',
                'description' => 'A gilded boulder balanced on a cliff edge in Mon State, reached by open truck and a short climb to the summit terrace.',
                'food_info' => 'Mountain-road stalls sell grilled snacks, quail eggs, and sweet tea; hotels near the base serve Mon curries.',
                'featured_food' => 'Mon curry',
                'weather_info' => 'Cool and often misty on the summit. Heavy monsoon rain from June to September.',
                'culture_info' => 'A major pilgrimage site where men apply gold leaf to the rock and families keep overnight vigils.',
                'latitude' => 17.482222,
                'longitude' => 97.098056,
            ],
            [
                'place_name' => 'Uppatasanti Pagoda',
                'country' => Country::MYANMAR,
                'city_name' => 'Naypyidaw',
                'description' => 'A modern replica of Shwedagon at the centre of Myanmar’s planned capital, surrounded by wide ceremonial plazas.',
                'food_info' => 'Capital hotel restaurants and Myoma market food courts serve Bamar rice plates and Shan noodles.',
                'featured_food' => 'Shan noodles',
                'weather_info' => 'Hot central-plains climate. Early morning and sunset visits are the most comfortable.',
                'culture_info' => 'State ceremonies, a white elephant enclosure, and a hollow stupa you can walk inside.',
                'latitude' => 19.740278,
                'longitude' => 96.107500,
            ],
            [
                'place_name' => 'Ngapali Beach',
                'country' => Country::MYANMAR,
                'city_name' => 'Thandwe',
                'description' => 'Myanmar’s calmest stretch of Bay of Bengal coast, with palm-lined sand, fishing boats, and low-rise beach resorts.',
                'food_info' => 'Grilled prawns, crab curry, and coconut rice cooked by beach kitchens the same morning the catch lands.',
                'featured_food' => 'Grilled prawns',
                'weather_info' => 'Dry and swimmable from November to April; most resorts close during the monsoon.',
                'culture_info' => 'Rakhine fishing villages, drying-fish yards, and ox carts still working the shoreline at dawn.',
                'latitude' => 18.450000,
                'longitude' => 94.366667,
            ],
            [
                'place_name' => 'U Bein Bridge',
                'country' => Country::MYANMAR,
                'city_name' => 'Mandalay',
                'description' => 'A 1.2 km teak footbridge across Taungthaman Lake in Amarapura, best seen as monks and locals cross at sunset.',
                'food_info' => 'Lakeside tea shops, fried snacks, and Amarapura noodle stalls near the bridge approach.',
                'featured_food' => 'Amarapura noodles',
                'weather_info' => 'The lake is fullest after the rains; the dry season exposes farmland under the bridge.',
                'culture_info' => 'A working commuter bridge since the 1850s, and one of Myanmar’s most photographed daily rituals.',
                'latitude' => 21.888889,
                'longitude' => 96.055833,
            ],
            [
                'place_name' => 'Bukchon Hanok Village',
                'country' => Country::KOREA,
                'city_name' => 'Seoul',
                'description' => 'Sloping lanes of restored hanok houses between Gyeongbokgung and Changdeokgung, with rooftop views over old Seoul.',
                'food_info' => 'Samgyetang, hand-cut noodles, and traditional tea houses in nearby Samcheong-dong.',
                'featured_food' => 'Samgyetang',
                'weather_info' => 'Steep lanes are hard work in humid August; spring and autumn are ideal.',
                'culture_info' => 'A residential heritage district — quiet hours are enforced and hanbok photo walks are popular.',
                'latitude' => 37.582604,
                'longitude' => 126.983998,
            ],
            [
                'place_name' => 'Haeundae Beach',
                'country' => Country::KOREA,
                'city_name' => 'Busan',
                'description' => 'Korea’s best known city beach, framed by high-rise towers, festival stages, and the Haeundae Blueline park.',
                'food_info' => 'Raw fish at Millak Town, milmyeon noodles, and late-night pojangmacha along the promenade.',
                'featured_food' => 'Milmyeon',
                'weather_info' => 'Official swimming season runs July to August; the seafront stays walkable year-round.',
                'culture_info' => 'Summer festivals, sand art events, and Busan’s beach-plus-metropolis lifestyle.',
                'latitude' => 35.158889,
                'longitude' => 129.160556,
            ],
            [
                'place_name' => 'Songdo Central Park',
                'country' => Country::KOREA,
                'city_name' => 'Incheon',
                'description' => 'A seawater canal park at the heart of Songdo’s built-from-scratch smart city, minutes from Incheon Airport.',
                'food_info' => 'International food halls, Korean-Italian cafes, and Incheon Chinatown jjajangmyeon nearby.',
                'featured_food' => 'Jjajangmyeon',
                'weather_info' => 'Coastal wind makes winter feel colder; the canal boats run in the warmer months.',
                'culture_info' => 'A case study in planned-city living, often compared with older organic Korean neighbourhoods.',
                'latitude' => 37.392500,
                'longitude' => 126.639722,
            ],
            [
                'place_name' => 'Seongsan Ilchulbong',
                'country' => Country::KOREA,
                'city_name' => 'Jeju',
                'description' => 'A tuff cone rising straight from the sea on Jeju’s east coast, climbed in under an hour for a crater-rim sunrise.',
                'food_info' => 'Haenyeo-run seafood shacks, abalone porridge, and Jeju tangerine desserts at the foot of the cone.',
                'featured_food' => 'Abalone porridge',
                'weather_info' => 'Windy and exposed. Clear winter mornings give the sharpest sunrise views.',
                'culture_info' => 'A UNESCO natural site and the stage for Jeju’s New Year sunrise festival.',
                'latitude' => 33.458056,
                'longitude' => 126.942500,
            ],
            [
                'place_name' => 'Namsan Seoul Tower',
                'country' => Country::KOREA,
                'city_name' => 'Seoul',
                'description' => 'Seoul’s central hilltop landmark, reached by cable car or forest path, with a 360-degree view of the capital.',
                'food_info' => 'Observatory restaurants above, and Myeongdong street food a short walk downhill.',
                'featured_food' => 'Myeongdong street food',
                'weather_info' => 'Visibility is best on dry autumn and winter days; summer haze softens the skyline.',
                'culture_info' => 'Love-lock terraces, evening light shows, and a Joseon-era beacon site on the same ridge.',
                'latitude' => 37.551169,
                'longitude' => 126.988227,
            ],
        ];

        foreach ($samples as $sample) {
            $city = City::query()->where('city_name', $sample['city_name'])->first();

            if (! $city) {
                continue;
            }

            $slug = Str::slug($sample['place_name']);

            Place::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'city_id' => $city->id,
                    'country' => $sample['country'],
                    'place_name' => $sample['place_name'],
                    'description' => $sample['description'],
                    'food_info' => $sample['food_info'],
                    'featured_food' => $sample['featured_food'] ?? null,
                    'weather_info' => $sample['weather_info'],
                    'culture_info' => $sample['culture_info'],
                    'latitude' => $sample['latitude'],
                    'longitude' => $sample['longitude'],
                ]
            );
        }
    }
}
