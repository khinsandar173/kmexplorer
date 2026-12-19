<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Place;
use App\Models\PlaceComparison;
use Illuminate\Database\Seeder;

class PlaceComparisonSeeder extends Seeder
{
    public function run(): void
    {
        $pairs = [
            [
                'myanmar_slug' => 'bagan-temple-plains',
                'korea_slug' => 'bulguksa-temple',
                'category_slug' => 'historical-heritage',
                'comparison_title' => 'Sacred Temple Landscapes',
                'similarity_reason' => 'Bagan and Bulguksa are both living Buddhist landscapes: thousands of brick temples on a dry plain in Myanmar, and a carefully composed Silla temple on a Korean hillside. Travelers come for architecture, pilgrimage, and sunrise or autumn light rather than nightlife.',
                'historical_context' => 'Bagan rose as a Buddhist kingdom between the 9th and 13th centuries. Bulguksa was first built in the 8th century under Silla and later restored, with Seokguram grotto nearby. Both sites show how royal power once used temple building to define a nation’s identity.',
                'climate_info' => [
                    'myanmar' => [
                        'summary' => 'Hot, dry plains with a clear cool season. Temple climbing is easiest in the early morning.',
                        'best_season' => 'November to February',
                    ],
                    'korea' => [
                        'summary' => 'Four seasons. Spring cherry blossoms and autumn maples make the temple woods especially photogenic.',
                        'best_season' => 'April to June, September to November',
                    ],
                ],
                'is_featured' => true,
            ],
            [
                'myanmar_slug' => 'bagan-temple-plains',
                'korea_slug' => 'gyeongbokgung-palace',
                'category_slug' => 'historical-heritage',
                'comparison_title' => 'Royal Power on Display',
                'similarity_reason' => 'Both places were built to show royal authority. Bagan’s temple plains mark a Buddhist kingdom; Gyeongbokgung is the ceremonial heart of Joseon Seoul. Visitors compare scale, ritual, and how each site sits next to modern life.',
                'historical_context' => 'Bagan’s kings sponsored thousands of temples. Gyeongbokgung opened in 1395 as Joseon’s main palace, was destroyed and rebuilt, and now hosts changing-of-the-guard ceremonies in the middle of the capital.',
                'climate_info' => [
                    'myanmar' => [
                        'summary' => 'Tropical dry zone. Harsh midday heat from March to May.',
                        'best_season' => 'November to February',
                    ],
                    'korea' => [
                        'summary' => 'Continental seasons. Hot summers, cold winters, and a short comfortable spring and autumn.',
                        'best_season' => 'April to June, September to November',
                    ],
                ],
                'is_featured' => false,
            ],
            [
                'myanmar_slug' => 'shwedagon-pagoda',
                'korea_slug' => 'gyeongbokgung-palace',
                'category_slug' => 'spiritual-cultural',
                'comparison_title' => 'National Symbols of Faith and Court',
                'similarity_reason' => 'Shwedagon is Myanmar’s most visited sacred site. Gyeongbokgung is Korea’s most visited royal palace. Together they show how religion and monarchy still shape first-time itineraries in Yangon and Seoul.',
                'historical_context' => 'Shwedagon has been rebuilt for centuries as a stupa of national devotion. Gyeongbokgung represents Joseon court culture, hanbok photography, and the mountain-backed geometry of old Seoul.',
                'climate_info' => [
                    'myanmar' => [
                        'summary' => 'Warm and humid. Monsoon rains from June to October make marble terraces slippery.',
                        'best_season' => 'November to February',
                    ],
                    'korea' => [
                        'summary' => 'Four distinct seasons. Winter palace visits are crisp; summer is humid.',
                        'best_season' => 'April to June, September to November',
                    ],
                ],
                'is_featured' => true,
            ],
            [
                'myanmar_slug' => 'inle-lake',
                'korea_slug' => 'jeju-olle-trails',
                'category_slug' => 'natural-landscape',
                'comparison_title' => 'Water, Villages, and Slow Travel',
                'similarity_reason' => 'Inle Lake and Jeju’s Olle trails are slow, outdoor trips: boats and stilt villages in Shan State, cliff walks and fishing hamlets on Jeju. Both reward travelers who want landscape and local work, not only monuments.',
                'historical_context' => 'Intha communities built a life on the lake with floating gardens and one-leg rowing. Jeju’s Olle routes follow older coastal paths and sit beside Haenyeo diving culture and island mythology.',
                'climate_info' => [
                    'myanmar' => [
                        'summary' => 'Highland lake weather. Cooler nights than Bagan or Mandalay, with misty mornings.',
                        'best_season' => 'October to March',
                    ],
                    'korea' => [
                        'summary' => 'Mild island climate, often windy. Rain can close cliff sections after typhoons.',
                        'best_season' => 'April to June, September to October',
                    ],
                ],
                'is_featured' => true,
            ],
            [
                'myanmar_slug' => 'mandalay-royal-palace',
                'korea_slug' => 'gyeongbokgung-palace',
                'category_slug' => 'historical-heritage',
                'comparison_title' => 'Two Last Royal Capitals',
                'similarity_reason' => 'Mandalay Palace and Gyeongbokgung let students compare how two Asian courts used walls, axes, and ceremony. One sits in Upper Myanmar heat beside Mandalay Hill; the other sits under Bugaksan in central Seoul.',
                'historical_context' => 'Mandalay was founded in 1857 as Myanmar’s last royal capital before British annexation. Gyeongbokgung has a longer Joseon story, but both palaces are reconstructions that still teach layout, hierarchy, and national memory.',
                'climate_info' => [
                    'myanmar' => [
                        'summary' => 'Very hot before the monsoon. Shade and early entry matter.',
                        'best_season' => 'November to February',
                    ],
                    'korea' => [
                        'summary' => 'Seasonal dress is part of the visit — hanbok in spring and autumn is common.',
                        'best_season' => 'April to June, September to November',
                    ],
                ],
                'is_featured' => false,
            ],
            [
                'myanmar_slug' => 'shwedagon-pagoda',
                'korea_slug' => 'gamcheon-culture-village',
                'category_slug' => 'urban-experience',
                'comparison_title' => 'City Faith and City Color',
                'similarity_reason' => 'Yangon’s golden ridge and Busan’s painted hillside show two urban identities: a pilgrimage skyline versus a harbor neighborhood remade through art. Useful for comparing city walks, not only temples.',
                'historical_context' => 'Shwedagon has anchored Yangon’s spiritual map for centuries. Gamcheon grew from a postwar hillside settlement and later became a public art village overlooking Busan port.',
                'climate_info' => [
                    'myanmar' => [
                        'summary' => 'Tropical city heat. Evening visits to the pagoda are cooler and more atmospheric.',
                        'best_season' => 'November to February',
                    ],
                    'korea' => [
                        'summary' => 'Coastal humidity. Steep lanes are tiring in midsummer.',
                        'best_season' => 'April to June, September to November',
                    ],
                ],
                'is_featured' => true,
            ],
            [
                'myanmar_slug' => 'ngapali-beach',
                'korea_slug' => 'haeundae-beach',
                'category_slug' => 'coastal-islands',
                'comparison_title' => 'Quiet Coast and City Beach',
                'similarity_reason' => 'Both are their country’s signature beach, but the experience is opposite: Ngapali is low-rise, seasonal, and village-paced, while Haeundae sits under high-rise towers with metro access and year-round nightlife. A useful pair for students comparing tourism development models.',
                'historical_context' => 'Ngapali grew slowly around Rakhine fishing villages and only opened to international resorts in the 1990s. Haeundae has been a Korean holiday beach since the colonial-era spa hotels and became a dense urban district during Busan’s postwar growth.',
                'climate_info' => [
                    'myanmar' => [
                        'summary' => 'Swimmable in the dry season; most resorts close during the southwest monsoon.',
                        'best_season' => 'November to April',
                    ],
                    'korea' => [
                        'summary' => 'Official swimming season is short, but the promenade and seafront cafes work all year.',
                        'best_season' => 'June to September',
                    ],
                ],
                'is_featured' => true,
            ],
            [
                'myanmar_slug' => 'ngapali-beach',
                'korea_slug' => 'jeju-olle-trails',
                'category_slug' => 'coastal-islands',
                'comparison_title' => 'Two Ways to Walk the Coast',
                'similarity_reason' => 'Both trips are about shoreline and slow days rather than monuments. Ngapali is walked barefoot between fishing villages; Jeju’s Olle routes are waymarked coastal paths with stamps and stages. Good for comparing how a country packages a coastline for visitors.',
                'historical_context' => 'Ngapali’s beach economy still runs alongside working fishing families. The Olle Trail network was created in 2007 to spread visitors beyond Jeju’s bus-tour sites and follows older village and herding paths.',
                'climate_info' => [
                    'myanmar' => [
                        'summary' => 'Hot and humid coast. Walking is comfortable only early and late in the day.',
                        'best_season' => 'November to April',
                    ],
                    'korea' => [
                        'summary' => 'Mild but windy island weather. Typhoon season can close cliff sections.',
                        'best_season' => 'April to June, September to October',
                    ],
                ],
                'is_featured' => false,
            ],
            [
                'myanmar_slug' => 'inle-lake',
                'korea_slug' => 'seongsan-ilchulbong',
                'category_slug' => 'natural-landscape',
                'comparison_title' => 'Water, Volcano, and Sunrise',
                'similarity_reason' => 'Both are early-morning landscapes shaped by water: a highland lake worked by Intha rowers, and a tuff cone climbed at dawn above the Jeju sea. Each is protected, photographed, and central to its region’s identity.',
                'historical_context' => 'Inle’s floating gardens and stilt villages were built up over generations of lake farming. Seongsan Ilchulbong formed in a shallow-water volcanic eruption and is now a UNESCO natural heritage site and New Year sunrise venue.',
                'climate_info' => [
                    'myanmar' => [
                        'summary' => 'Cool highland mornings with lake mist; wet from June to October.',
                        'best_season' => 'October to March',
                    ],
                    'korea' => [
                        'summary' => 'Exposed and windy. Clear winter mornings give the sharpest sunrise.',
                        'best_season' => 'March to June, October to December',
                    ],
                ],
                'is_featured' => true,
            ],
            [
                'myanmar_slug' => 'u-bein-bridge',
                'korea_slug' => 'bukchon-hanok-village',
                'category_slug' => 'historical-heritage',
                'comparison_title' => 'Wooden Heritage Still in Daily Use',
                'similarity_reason' => 'Neither site is a museum. U Bein is a teak bridge people still commute across; Bukchon is a residential hanok district where visitors walk past front doors. Both raise the same question: how do you keep old timber architecture alive without turning residents into a backdrop?',
                'historical_context' => 'U Bein was built in the 1850s from reclaimed palace teak at Amarapura. Bukchon’s hanok stock largely dates from the 1920s and 1930s and has been protected and restored under Seoul city programmes since the 2000s.',
                'climate_info' => [
                    'myanmar' => [
                        'summary' => 'Dusty and hot before the rains; the lake under the bridge fills after the monsoon.',
                        'best_season' => 'November to February',
                    ],
                    'korea' => [
                        'summary' => 'Steep lanes are hard in humid August; autumn light suits the tiled roofs.',
                        'best_season' => 'April to June, September to November',
                    ],
                ],
                'is_featured' => false,
            ],
            [
                'myanmar_slug' => 'uppatasanti-pagoda',
                'korea_slug' => 'songdo-central-park',
                'category_slug' => 'urban-experience',
                'comparison_title' => 'Two Planned Capitals',
                'similarity_reason' => 'Both sit at the centre of a city that was designed on paper. Naypyidaw put a replica of Shwedagon on ceremonial plazas; Songdo put a seawater canal park between smart-city towers. Together they show two very different bets on what a new city should be built around.',
                'historical_context' => 'Naypyidaw became Myanmar’s administrative capital in 2005 and Uppatasanti Pagoda was completed in 2009. Songdo was reclaimed from tidal flats from 2003 as an international business district beside Incheon Airport.',
                'climate_info' => [
                    'myanmar' => [
                        'summary' => 'Hot central plains with very little shade on the plazas.',
                        'best_season' => 'November to February',
                    ],
                    'korea' => [
                        'summary' => 'Reclaimed coastal land; winter wind off the Yellow Sea feels sharper than central Seoul.',
                        'best_season' => 'April to June, September to November',
                    ],
                ],
                'is_featured' => false,
            ],
            [
                'myanmar_slug' => 'kyaiktiyo-golden-rock',
                'korea_slug' => 'bulguksa-temple',
                'category_slug' => 'spiritual-cultural',
                'comparison_title' => 'Mountain Pilgrimage, Two Styles',
                'similarity_reason' => 'Both are Buddhist sites you climb to. Kyaiktiyo is an overnight pilgrimage to a gilded boulder with gold-leaf offerings; Bulguksa is a composed hillside temple visited as heritage and quiet practice. The contrast in ritual intensity is the point.',
                'historical_context' => 'Kyaiktiyo’s legend of a hair relic under the balancing rock has drawn Mon and Bamar pilgrims for centuries. Bulguksa was founded in the 8th century under Silla, rebuilt after wartime destruction, and listed by UNESCO with the Seokguram grotto.',
                'climate_info' => [
                    'myanmar' => [
                        'summary' => 'Cool and misty on the summit; the access road is rough in heavy rain.',
                        'best_season' => 'November to March',
                    ],
                    'korea' => [
                        'summary' => 'Four seasons in temple woods; spring blossom and autumn maple are peak visits.',
                        'best_season' => 'April to June, September to November',
                    ],
                ],
                'is_featured' => true,
            ],
            [
                'myanmar_slug' => 'shwedagon-pagoda',
                'korea_slug' => 'namsan-seoul-tower',
                'category_slug' => 'urban-experience',
                'comparison_title' => 'Landmarks That Light the Skyline',
                'similarity_reason' => 'Each city has one lit landmark you can see from far away and visit at night. Shwedagon is sacred and gold; Namsan Tower is secular and a viewpoint. Both are the default first evening of a trip.',
                'historical_context' => 'Shwedagon has been Yangon’s spiritual high point for centuries and stays open into the evening. Namsan carried Joseon-era signal beacons before the broadcast tower opened in 1971 and became a public observatory in 1980.',
                'climate_info' => [
                    'myanmar' => [
                        'summary' => 'Evening visits are cooler; marble terraces are slippery in monsoon rain.',
                        'best_season' => 'November to February',
                    ],
                    'korea' => [
                        'summary' => 'Autumn and winter nights have the clearest long-distance views.',
                        'best_season' => 'September to December',
                    ],
                ],
                'is_featured' => false,
            ],
            [
                'myanmar_slug' => 'bagan-temple-plains',
                'korea_slug' => 'seongsan-ilchulbong',
                'category_slug' => 'natural-landscape',
                'comparison_title' => 'Sunrise as the Main Event',
                'similarity_reason' => 'Both trips are planned around one early alarm. Bagan’s temples appear out of plain mist; Seongsan’s crater rim opens onto the sea. Neither works well as a midday visit, which changes how you build the itinerary around them.',
                'historical_context' => 'Bagan’s viewing terraces and balloon flights grew around a medieval temple landscape. Seongsan’s sunrise reputation is formalised in Jeju’s annual New Year festival on the cone.',
                'climate_info' => [
                    'myanmar' => [
                        'summary' => 'Cool dry-season mornings are best; heat builds quickly after 9am.',
                        'best_season' => 'November to February',
                    ],
                    'korea' => [
                        'summary' => 'Wind and cloud decide the view; winter mornings are cold but clear.',
                        'best_season' => 'October to March',
                    ],
                ],
                'is_featured' => false,
            ],
        ];

        foreach ($pairs as $pair) {
            $myanmarPlace = Place::query()->where('slug', $pair['myanmar_slug'])->first();
            $koreaPlace = Place::query()->where('slug', $pair['korea_slug'])->first();
            $categoryId = Category::query()->where('category_slug', $pair['category_slug'])->value('id');

            if (! $myanmarPlace || ! $koreaPlace || ! $categoryId) {
                continue;
            }

            PlaceComparison::query()->updateOrCreate(
                [
                    'place_a_id' => $myanmarPlace->id,
                    'place_b_id' => $koreaPlace->id,
                    'category_id' => $categoryId,
                ],
                [
                    'comparison_title' => $pair['comparison_title'],
                    'similarity_reason' => $pair['similarity_reason'],
                    'historical_context' => $pair['historical_context'],
                    'climate_info' => $pair['climate_info'],
                    'is_featured' => $pair['is_featured'],
                ]
            );
        }
    }
}
