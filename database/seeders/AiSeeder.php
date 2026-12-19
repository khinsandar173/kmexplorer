<?php

namespace Database\Seeders;

use App\Models\AiSetting;
use App\Models\KnowledgeBase;
use App\Services\AI\Providers\GeminiProvider;
use App\Services\AI\Providers\OpenAiProvider;
use Illuminate\Database\Seeder;

class AiSeeder extends Seeder
{
    public function run(): void
    {
        $gemini = AiSetting::query()->firstOrNew(['provider' => AiSetting::PROVIDER_GEMINI]);
        $gemini->model_name = $gemini->model_name ?: GeminiProvider::DEFAULT_MODEL;
        if (! $gemini->exists || (! $gemini->hasApiKey() && env('GEMINI_API_KEY'))) {
            $gemini->api_key = env('GEMINI_API_KEY');
        }
        if (! $gemini->exists) {
            $gemini->is_active = true;
            $gemini->temperature = 0.30;
            $gemini->max_tokens = 400;
        }
        $gemini->save();

        $openai = AiSetting::query()->firstOrNew(['provider' => AiSetting::PROVIDER_OPENAI]);
        $openai->model_name = $openai->model_name ?: OpenAiProvider::DEFAULT_MODEL;
        if (! $openai->exists || (! $openai->hasApiKey() && env('OPENAI_API_KEY'))) {
            $openai->api_key = env('OPENAI_API_KEY');
        }
        if (! $openai->exists) {
            $openai->is_active = false;
            $openai->temperature = 0.30;
            $openai->max_tokens = 400;
        }
        $openai->save();

        $chunks = [
            [
                'slug' => 'km-explore-comparison-guide',
                'title' => 'KM Explore Cross-Border Comparison Guide',
                'category' => 'platform',
                'keywords' => 'compare, comparison, myanmar, korea, how it works, pair, နှိုင်းယှဉ်, 비교',
                'content' => 'KM Explore pairs curated destinations between Myanmar and South Korea across 5 categories: Historical & Royal Heritage, Nature & Landscapes, Urban & Nightlife, Coastal & Island Retreats, and Spiritual & Sacred Sites. Visitors pick one Myanmar place and one South Korea place to read side-by-side notes on history, climate, food, and culture.',
            ],
            [
                'slug' => 'best-season-weather-guide',
                'title' => 'Best Seasons & Climate (Myanmar vs South Korea)',
                'category' => 'weather',
                'keywords' => 'weather, climate, season, rain, monsoon, winter, spring, autumn, ရာသီဥတု, မိုးရာသီ, 날씨, 계절',
                'content' => 'Myanmar is best visited in the cool dry season from November to February (Bagan, Yangon, Mandalay, Ngapali), while highland towns like Kalaw and Inle Lake stay cooler year-round. South Korea is ideal in spring (April–June for cherry blossoms) and autumn (September–November for foliage in Seoraksan, Gyeongju, and Seoul).',
            ],
            [
                'slug' => 'signature-food-and-dining',
                'title' => 'Signature Food & Local Dining Across Myanmar and Korea',
                'category' => 'food',
                'keywords' => 'food, dish, cuisine, eat, mohinga, shan noodles, laphet, bibimbap, barbecue, seafood, အစားအစာ, မုန့်ဟင်းခါး, 음식, 맛집',
                'content' => 'Myanmar highlights include Mohinga and Laphet Thoke in Yangon, Shan Tofu Nway and fish rice in Inle Lake, Tamarind snacks in Bagan, and grilled Bay of Bengal seafood in Ngapali. South Korea highlights include royal court cuisine in Seoul, Milmyeon and Jagalchi raw fish in Busan, Black Pork and abalone porridge in Jeju, and Hwangnam bread in Gyeongju.',
            ],
            [
                'slug' => 'cultural-etiquette-and-dress',
                'title' => 'Temple & Palace Etiquette in Myanmar and South Korea',
                'category' => 'culture',
                'keywords' => 'culture, etiquette, dress, temple, pagoda, palace, shoes, hanbok, ယဉ်ကျေးမှု, ဘုရား, 문화, 예절, 한복',
                'content' => 'In Myanmar pagodas (Shwedagon, Bagan, Golden Rock, U Bein), visitors must remove shoes and socks entirely and cover shoulders and knees. In South Korea palaces (Gyeongbokgung) and Buddhist temples (Bulguksa), shoes stay on outdoors (removed only inside wooden worship halls), and wearing traditional Hanbok grants free palace entry.',
            ],
            [
                'slug' => 'tours-and-booking-requests',
                'title' => 'Tour Packages & Booking Requests on KM Explore',
                'category' => 'tours',
                'keywords' => 'tour, package, booking, price, bundle, cancel, itinerary, ခရီးစဉ်, ဘွတ်ကင်, 투어, 예약',
                'content' => 'KM Explore offers single-destination day tours and multi-stop same-country bundle itineraries (priced in MMK for Myanmar and KRW for South Korea). Signed-in travelers submit a booking request (no upfront payment); requests start as Pending until confirmed by an admin, and users can cancel their own pending requests anytime from My Bookings.',
            ],
            [
                'slug' => 'currency-and-transport-tips',
                'title' => 'Currency & Getting Around in Myanmar and South Korea',
                'category' => 'logistics',
                'keywords' => 'currency, money, mmk, krw, airport, train, bus, flight, ငွေကြေး, လေဆိပ်, 통화, 공항, 교통',
                'content' => 'Myanmar uses Myanmar Kyat (MMK) with domestic airports in Yangon, Mandalay, Bagan (Nyaung U), Inle (Heho), and Ngapali (Thandwe). South Korea uses South Korean Won (KRW) with Incheon/Gimpo/Gimhae/Jeju airports, KTX high-speed rail linking Seoul, Gyeongju, and Busan, and T-money transit cards.',
            ],
        ];

        foreach ($chunks as $chunk) {
            KnowledgeBase::query()->updateOrCreate(
                ['slug' => $chunk['slug']],
                array_merge($chunk, ['is_active' => true])
            );
        }
    }
}
