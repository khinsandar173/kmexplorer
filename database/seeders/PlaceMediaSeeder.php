<?php

namespace Database\Seeders;

use App\Models\Place;
use App\Models\PlaceImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Downloads freely licensed Wikimedia Commons photos for the seeded places.
 *
 * The first file of each place becomes the main visual (MV) used by the hero,
 * the rest become the detail gallery. Credit strings are stored because the
 * CC BY / CC BY-SA licences require attribution.
 */
class PlaceMediaSeeder extends Seeder
{
    protected const USER_AGENT = 'KMExploreThesisBot/1.0 (university project)';

    protected const WIDTH = 1600;

    /**
     * slug => list of [commons file name, credit]
     */
    protected array $manifest = [
        'shwedagon-pagoda' => [
            ['Shwedagon Zedi Daw Yangon 4.jpg', 'Photo: kallerna / Wikimedia Commons (CC BY-SA 4.0)'],
            ['20160813 Shwedagon Pagoda 9949 DxO.jpg', 'Photo: Jakub Hałun / Wikimedia Commons (CC BY-SA 4.0)'],
            ['Shwedagon Zedi Daw Yangon 11.jpg', 'Photo: kallerna / Wikimedia Commons (CC BY-SA 4.0)'],
        ],
        'bagan-temple-plains' => [
            ['Old Bagan, Myanmar, Landscape of ancient Bagan city.jpg', 'Photo: Vyacheslav Argenberg / Wikimedia Commons (CC BY 4.0)'],
            ['Bagan, Myanmar, Htilominlo Temple and other Buddhist stupas in Bagan plain.jpg', 'Photo: Vyacheslav Argenberg / Wikimedia Commons (CC BY 4.0)'],
            ['Bagan, Myanmar, Sulamani Temple 2.jpg', 'Photo: Vyacheslav Argenberg / Wikimedia Commons (CC BY 4.0)'],
        ],
        'inle-lake' => [
            ['Leg Rowing Fisherman Inle Lake Myanmar.jpg', 'Photo: Benh Lieu Song / Wikimedia Commons (CC BY-SA 4.0)'],
            ['20160805 - Inle Lake, Myanmar - 8453 DxO.jpg', 'Photo: Jakub Hałun / Wikimedia Commons (CC BY-SA 4.0)'],
            ['20160805 Inle Lake 7434.jpg', 'Photo: Jakub Hałun / Wikimedia Commons (CC BY-SA 4.0)'],
        ],
        'mandalay-royal-palace' => [
            ['Mandalay Palace, Myanmar.jpg', 'Photo: Vyacheslav Argenberg / Wikimedia Commons (CC BY 4.0)'],
            ['Mandalay, Mandalay Palace, Myanmar.jpg', 'Photo: Vyacheslav Argenberg / Wikimedia Commons (CC BY 4.0)'],
            ['Mandalay Palace 2, Myanmar.jpg', 'Photo: Vyacheslav Argenberg / Wikimedia Commons (CC BY 4.0)'],
        ],
        'kyaiktiyo-golden-rock' => [
            ['Kyaiktiyo Pagoda 9.jpg', 'Photo: Philip Nalangan / Wikimedia Commons (CC BY 4.0)'],
            ['Mount Kyaiktiyo (The Golden Rock) 18.jpg', 'Photo: Go-Myanmar / Wikimedia Commons (CC BY-SA 3.0)'],
            ['Mount Kyaiktiyo (The Golden Rock) 14.jpg', 'Photo: Go-Myanmar / Wikimedia Commons (CC BY-SA 3.0)'],
        ],
        'uppatasanti-pagoda' => [
            ['Naypyidaw -- Uppatasanti Pagoda Plaza at sunset.JPG', 'Photo: Hybernator / Wikimedia Commons (CC BY-SA 3.0)'],
            ['White elephant at Naypyidaw\'s Uppatasanti Pagoda.jpg', 'Photo: Peerapat Wimolrungkarat / Wikimedia Commons (CC BY 2.0)'],
        ],
        'ngapali-beach' => [
            ['Ngapali Beach, Myanmar (11007417563).jpg', 'Photo: ReflectedSerendipity / Wikimedia Commons (CC BY-SA 2.0)'],
            ['Ngapali Beach, Myanmar (10860150965).jpg', 'Photo: ReflectedSerendipity / Wikimedia Commons (CC BY-SA 2.0)'],
            ['Ngapali Beach, Myanmar (10860160605).jpg', 'Photo: ReflectedSerendipity / Wikimedia Commons (CC BY-SA 2.0)'],
        ],
        'u-bein-bridge' => [
            ['U Bein Bridge Mandalay 4.jpg', 'Photo: kallerna / Wikimedia Commons (CC BY-SA 4.0)'],
            ['U Bein Bridge, Women with umbrellas, Amarapura, Mandalay, Myanmar.jpg', 'Photo: Vyacheslav Argenberg / Wikimedia Commons (CC BY 4.0)'],
            ['U Bein Bridge Amarapura 2.jpg', 'Photo: Philip Nalangan / Wikimedia Commons (CC BY-SA 4.0)'],
        ],
        'gyeongbokgung-palace' => [
            ['Gyeonghoeru (Royal Banquet Hall) at Gyeongbokgung Palace, Seoul.jpg', 'Photo: Frank Schulenburg / Wikimedia Commons (CC BY-SA 4.0)'],
            ['Front view of Jibokjae Hall under blue sky at Gyeongbokgung Palace in Seoul.jpg', 'Photo: Basile Morin / Wikimedia Commons (CC BY-SA 4.0)'],
            ['Water reflection of Hyangwonjeong Pavilion at Gyeongbokgung Palace in Seoul.jpg', 'Photo: Basile Morin / Wikimedia Commons (CC BY-SA 4.0)'],
        ],
        'bulguksa-temple' => [
            ['Bulguksa temple entrance gate stairs flower bed and blue sky in Gyeongju South Korea.jpg', 'Photo: Basile Morin / Wikimedia Commons (CC BY-SA 4.0)'],
            ['Courtyard of colorful paper lanterns and shadow patterns at Bulguksa temple Gyeongju South Korea.jpg', 'Photo: Basile Morin / Wikimedia Commons (CC BY-SA 4.0)'],
            ['Many colorful flowerpots in front of Bulguksa temple in Gyeongju South Korea.jpg', 'Photo: Basile Morin / Wikimedia Commons (CC BY-SA 4.0)'],
        ],
        'gamcheon-culture-village' => [
            ['Colorful houses in Gamcheon Culture Village at sunset in Busan South Korea.jpg', 'Photo: Basile Morin / Wikimedia Commons (CC BY-SA 4.0)'],
            ['Gamcheon Culture Village.jpg', 'Photo: Bernard Gagnon / Wikimedia Commons (CC0)'],
            ['Gamcheon Culture Village in Busan, South Korea.jpg', 'Photo: VN.NguyenDucDuy / Wikimedia Commons (CC BY-SA 4.0)'],
        ],
        'jeju-olle-trails' => [
            ['Jeju Olle Route 14.jpg', 'Photo: Jeju Olle Foundation / Wikimedia Commons (CC BY-SA 4.0)'],
            ['Jeju Olle Route 16.jpg', 'Photo: Jeju Olle Foundation / Wikimedia Commons (CC BY-SA 4.0)'],
            ['Jeju Olle Trail Route 02 3.jpg', 'Photo: Jeju Olle Foundation / Wikimedia Commons (CC BY-SA 4.0)'],
        ],
        'seongsan-ilchulbong' => [
            ['Hydrangea macrophylla in front of Seongsan Ilchulbong volcano at blue hour in Jeju Island South Korea.jpg', 'Photo: Basile Morin / Wikimedia Commons (CC BY-SA 4.0)'],
            ['Seongsan Ilchulbong from the air.jpg', 'Photo: Korea.net / Korean Culture and Information Service (CC BY-SA 2.0)'],
            ['Seongsan, Jeju Island.jpg', 'Photo: Bernard Gagnon / Wikimedia Commons (CC0)'],
        ],
        'bukchon-hanok-village' => [
            ['Bukchon-ro 11-gil street with hanok houses in Bukchon Hanok Village Seoul.jpg', 'Photo: Basile Morin / Wikimedia Commons (CC BY-SA 4.0)'],
            ['Traditional hanok house with wooden doors along a steeply sloping street in Bukchon Hanok Village Seoul.jpg', 'Photo: Basile Morin / Wikimedia Commons (CC BY-SA 4.0)'],
            ['Gyedong-gil street with climbing plants at golden hour in Seoul South Korea.jpg', 'Photo: Basile Morin / Wikimedia Commons (CC BY-SA 4.0)'],
        ],
        'haeundae-beach' => [
            ['Haeundae Beach in Busan.jpg', 'Photo: StephNurnberg / Wikimedia Commons (CC BY 2.0)'],
            ['Busan City Haeundae Beach KOGL (01).jpg', 'Photo: Busan Metropolitan City (KOGL Type 1)'],
        ],
        'songdo-central-park' => [
            ['Songdo Central Park at night.jpg', 'Photo: Raccoon Dog / Wikimedia Commons (CC BY-SA 4.0)'],
            ['South Korea, Incheon, Songdo, the Sharp Central Park Towers.jpg', 'Photo: Vincent van Zeijst / Wikimedia Commons (CC BY-SA 4.0)'],
            ['Songdo Convensia and Central Park View.jpg', 'Photo: Ken Eckert / Wikimedia Commons (CC BY-SA 4.0)'],
        ],
        'namsan-seoul-tower' => [
            ['Namsan Tower sunset, Seoul.jpg', 'Photo: Rtflakfizer / Wikimedia Commons (CC BY-SA 4.0)'],
            ['Namsan Tower, Seoul - Namsan2299.jpg', 'Photo: lumoplank / Wikimedia Commons (CC0)'],
        ],
    ];

    public function run(): void
    {
        $disk = Storage::disk('public');

        foreach ($this->manifest as $slug => $files) {
            $place = Place::query()->where('slug', $slug)->first();

            if (! $place) {
                continue;
            }

            $stored = [];

            foreach (array_values($files) as $index => [$fileName, $credit]) {
                $target = $index === 0
                    ? "places/thumbnails/{$slug}.jpg"
                    : sprintf('places/gallery/%s-%d.jpg', $slug, $index);

                if (! $disk->exists($target)) {
                    $bytes = $this->download($fileName);

                    if ($bytes === null) {
                        $this->command?->warn("Could not download {$fileName} for {$slug}.");

                        continue;
                    }

                    $disk->put($target, $bytes);
                }

                $stored[] = ['path' => $target, 'credit' => $credit];
            }

            if (! $stored) {
                continue;
            }

            $main = array_shift($stored);

            $place->forceFill([
                'thumbnail' => $main['path'],
                'photo_credit' => $main['credit'],
            ])->save();

            foreach ($stored as $sortOrder => $image) {
                PlaceImage::query()->updateOrCreate(
                    [
                        'place_id' => $place->id,
                        'image_path' => $image['path'],
                    ],
                    [
                        'photo_credit' => $image['credit'],
                        'sort_order' => $sortOrder + 1,
                    ]
                );
            }
        }
    }

    protected function download(string $commonsFileName): ?string
    {
        $url = sprintf(
            'https://commons.wikimedia.org/wiki/Special:FilePath/%s?width=%d',
            rawurlencode(Str::replace(' ', '_', $commonsFileName)),
            self::WIDTH
        );

        $context = stream_context_create([
            'http' => [
                'header' => 'User-Agent: '.self::USER_AGENT."\r\n",
                'timeout' => 60,
                'follow_location' => 1,
            ],
        ]);

        try {
            $bytes = @file_get_contents($url, false, $context);
        } catch (Throwable) {
            return null;
        }

        return is_string($bytes) && strlen($bytes) > 10000 ? $bytes : null;
    }
}
