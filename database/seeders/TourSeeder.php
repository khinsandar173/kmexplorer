<?php

namespace Database\Seeders;

use App\Models\Place;
use App\Models\Tour;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TourSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'title' => 'Shwedagon sunrise walk',
                'description' => 'An early visit around the terraces of Shwedagon, with time for tea and a neighbourhood walk after sunrise.',
                'duration_days' => 1,
                'price' => 35000,
                'max_guests' => 8,
                'stops' => [
                    ['place_slug' => 'shwedagon-pagoda', 'day' => 1],
                ],
            ],
            [
                'title' => 'Bagan temple plains day',
                'description' => 'A guided circuit of selected temples across the Bagan plain, paced for first-time visitors.',
                'duration_days' => 2,
                'price' => 120000,
                'max_guests' => 6,
                'stops' => [
                    ['place_slug' => 'bagan-temple-plains', 'day' => 1],
                    ['place_slug' => 'bagan-temple-plains', 'day' => 2],
                ],
            ],
            [
                'title' => 'Inle Lake boat morning',
                'description' => 'A lake boat morning through stilt villages and floating gardens, returning before the afternoon heat.',
                'duration_days' => 1,
                'price' => 80000,
                'max_guests' => 6,
                'stops' => [
                    ['place_slug' => 'inle-lake', 'day' => 1],
                ],
            ],
            [
                'title' => 'Gyeongbokgung palace morning',
                'description' => 'A palace-grounds walk with time in nearby Insadong afterwards. Hanbok rental is not included.',
                'duration_days' => 1,
                'price' => 89000,
                'max_guests' => 8,
                'stops' => [
                    ['place_slug' => 'gyeongbokgung-palace', 'day' => 1],
                ],
            ],
            [
                'title' => 'Jeju Olle coastal day',
                'description' => 'A one-day stretch of an Olle route with a seafood stop in a fishing village.',
                'duration_days' => 1,
                'price' => 95000,
                'max_guests' => 8,
                'stops' => [
                    ['place_slug' => 'jeju-olle-trails', 'day' => 1],
                ],
            ],
            [
                'title' => 'Haeundae seafront day',
                'description' => 'A paced day along Haeundae and the nearby promenade, with time for milmyeon or a market stop.',
                'duration_days' => 1,
                'price' => 75000,
                'max_guests' => 10,
                'stops' => [
                    ['place_slug' => 'haeundae-beach', 'day' => 1],
                ],
            ],
            [
                'title' => 'Yangon, Bagan and Inle circuit',
                'description' => 'A five-day Myanmar bundle: sunrise at Shwedagon, two temple days on the Bagan plain, then boat mornings on Inle Lake.',
                'duration_days' => 5,
                'price' => 420000,
                'max_guests' => 6,
                'stops' => [
                    ['place_slug' => 'shwedagon-pagoda', 'day' => 1],
                    ['place_slug' => 'bagan-temple-plains', 'day' => 2],
                    ['place_slug' => 'bagan-temple-plains', 'day' => 3],
                    ['place_slug' => 'inle-lake', 'day' => 4],
                    ['place_slug' => 'inle-lake', 'day' => 5],
                ],
            ],
            [
                'title' => 'Mandalay lake and palace days',
                'description' => 'Two days in Mandalay: the royal palace grounds, then a sunset walk on U Bein Bridge.',
                'duration_days' => 2,
                'price' => 145000,
                'max_guests' => 8,
                'stops' => [
                    ['place_slug' => 'mandalay-royal-palace', 'day' => 1],
                    ['place_slug' => 'u-bein-bridge', 'day' => 2],
                ],
            ],
            [
                'title' => 'Seoul palaces to Busan coast',
                'description' => 'A four-day Korea bundle from Gyeongbokgung and Bukchon lanes to Gamcheon’s hillside and a Haeundae seafront day.',
                'duration_days' => 4,
                'price' => 389000,
                'max_guests' => 8,
                'stops' => [
                    ['place_slug' => 'gyeongbokgung-palace', 'day' => 1],
                    ['place_slug' => 'bukchon-hanok-village', 'day' => 2],
                    ['place_slug' => 'gamcheon-culture-village', 'day' => 3],
                    ['place_slug' => 'haeundae-beach', 'day' => 4],
                ],
            ],
            [
                'title' => 'Jeju coast and sunrise cone',
                'description' => 'Three days on Jeju: an Olle coastal stretch, then two days around Seongsan Ilchulbong for the crater-rim sunrise.',
                'duration_days' => 3,
                'price' => 265000,
                'max_guests' => 8,
                'stops' => [
                    ['place_slug' => 'jeju-olle-trails', 'day' => 1],
                    ['place_slug' => 'seongsan-ilchulbong', 'day' => 2],
                    ['place_slug' => 'seongsan-ilchulbong', 'day' => 3],
                ],
            ],
        ];

        foreach ($packages as $package) {
            $resolvedStops = [];

            foreach ($package['stops'] as $stop) {
                $place = Place::query()->where('slug', $stop['place_slug'])->first();

                if (! $place) {
                    $resolvedStops = [];
                    break;
                }

                $resolvedStops[] = [
                    'place_id' => $place->id,
                    'day_number' => $stop['day'],
                ];
            }

            if ($resolvedStops === []) {
                continue;
            }

            $tour = Tour::query()->updateOrCreate(
                ['slug' => Str::slug($package['title'])],
                [
                    'place_id' => $resolvedStops[0]['place_id'],
                    'title' => $package['title'],
                    'description' => $package['description'],
                    'duration_days' => $package['duration_days'],
                    'price' => $package['price'],
                    'max_guests' => $package['max_guests'],
                    'is_published' => true,
                ]
            );

            $tour->syncStops($resolvedStops);
        }
    }
}
