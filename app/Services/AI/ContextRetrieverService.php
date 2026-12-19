<?php

namespace App\Services\AI;

use App\Models\KnowledgeBase;
use App\Models\Place;
use App\Models\PlaceComparison;
use App\Models\Tour;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ContextRetrieverService
{
    /**
     * Approximate character ceiling to guarantee < 500 tokens (~4 chars/token).
     */
    public const MAX_CONTEXT_CHARS = 1800;

    /**
     * Build a compact, token-optimized Hybrid RAG context string (< 500 tokens)
     * combining real-time MySQL `places` rows (limit 2) and `knowledge_bases` chunks (limit 2).
     */
    public function retrieveContext(string $userQuery): string
    {
        $keywords = $this->extractKeywords($userQuery);
        $matchedSlugs = $this->resolveLocalizedPlaceSlugs($keywords);

        $placeLines = $this->retrieveDynamicPlaces($keywords, $matchedSlugs);
        $kbLines = $this->retrieveStaticKnowledge($keywords);

        $sections = [];

        if ($placeLines !== []) {
            $sections[] = "[PLACES]\n".implode("\n", $placeLines);
        }

        if ($kbLines !== []) {
            $sections[] = "[KNOWLEDGE_BASE]\n".implode("\n", $kbLines);
        }

        if ($sections === []) {
            $sections[] = "[PLATFORM]\nKM Explore compares destinations, food, weather, and culture between Myanmar (MMK) and South Korea (KRW) via curated pairings and guided tour requests.";
        }

        $assembled = implode("\n\n", $sections);

        return Str::limit($assembled, self::MAX_CONTEXT_CHARS, '...');
    }

    /**
     * Synthesize a natural, localized concierge reply directly from the Hybrid RAG data
     * when no external LLM API key is configured yet (Offline / Local RAG Mode).
     */
    public function synthesizeLocalReply(string $userQuery, ?string $preferredLocale = null): string
    {
        $locale = $this->detectReplyLocale($userQuery, $preferredLocale ?? app()->getLocale());
        $previousLocale = app()->getLocale();
        app()->setLocale($locale);

        try {
            $normalized = mb_strtolower(trim($userQuery), 'UTF-8');

            if ($this->isGreeting($normalized)) {
                return match ($locale) {
                    'my' => "မင်္ဂလာပါ! KM Explore ၏ AI ခရီးသွားလက်ထောက် ဖြစ်ပါသည်။ 🇲🇲🇰🇷\n\nမြန်မာနှင့် တောင်ကိုရီးယားရှိ ခရီးစဉ်နေရာ ၁၇ ခု (ပုဂံ၊ ရွှေတိဂုံ၊ အင်းလေး၊ ငပလီ၊ ဆိုးလ်၊ ဘူဆန်၊ ဂျောင်းဂျူ၊ ဂျယ်ဂျူး စသည်)၊ အထင်ကရ အစားအစာများ၊ အကောင်းဆုံး ရာသီဥတုများနှင့် နှစ်နိုင်ငံ နှိုင်းယှဉ်ချက်များကို မေးမြန်းနိုင်ပါသည်။",
                    'ko' => "안녕하세요! KM Explore AI 여행 컨시어지입니다. 🇲🇲🇰🇷\n\n미얀마와 한국의 17개 주요 여행지(바간, 쉐다곤, 인레 호수, 응아팔리, 서울, 부산, 경주, 제주 등), 대표 음식, 추천 여행 계절 및 두 나라 비교 정보를 무엇이든 물어보세요.",
                    default => "Mingalaba & Annyeonghaseyo! I am your KM Explore Travel Concierge. 🇲🇲🇰🇷\n\nYou can ask me about our 17 destinations across Myanmar and South Korea (Bagan, Shwedagon, Inle Lake, Ngapali, Seoul, Busan, Gyeongju, Jeju), signature local dishes, best travel seasons, or curated cross-border comparisons.",
                };
            }

            $keywords = $this->extractKeywords($userQuery);
            $matchedSlugs = $this->resolveLocalizedPlaceSlugs($keywords);
            $places = $this->findMatchingPlaceModels($keywords, $matchedSlugs);

            $paragraphs = [];

            if ($places->isNotEmpty()) {
                foreach ($places as $place) {
                    $cityName = $place->city?->city_name ?? '';
                    $countryLabel = $place->country?->value === 'Myanmar'
                        ? ($locale === 'my' ? 'မြန်မာ' : ($locale === 'ko' ? '미얀마' : 'Myanmar'))
                        : ($locale === 'my' ? 'တောင်ကိုရီးယား' : ($locale === 'ko' ? '대한민국' : 'South Korea'));

                    $foodText = trim((string) ($place->featured_food ?: $place->food_info));
                    $weatherText = trim((string) $place->weather_info);

                    $pairLine = '';
                    if (Schema::hasTable('place_comparisons')) {
                        $pair = PlaceComparison::query()
                            ->with(['placeA', 'placeB'])
                            ->where(function ($query) use ($place) {
                                $query->where('place_a_id', $place->id)
                                    ->orWhere('place_b_id', $place->id);
                            })
                            ->orderByDesc('is_featured')
                            ->first();

                        if ($pair !== null) {
                            $counterpart = $pair->oppositePlace($place)?->place_name;

                            $pairLine = match ($locale) {
                                'my' => "\n  • နှိုင်းယှဉ်ချက်အတွဲ: {$pair->comparison_title} ({$counterpart}) — ".Str::limit($pair->similarity_reason, 140),
                                'ko' => "\n  • 추천 비교 페어: {$pair->comparison_title} ({$counterpart}) — ".Str::limit($pair->similarity_reason, 140),
                                default => "\n  • Curated Comparison: {$pair->comparison_title} (paired with {$counterpart}) — ".Str::limit($pair->similarity_reason, 140),
                            };
                        }
                    }

                    $paragraphs[] = match ($locale) {
                        'my' => "📍 {$place->place_name} ({$cityName}၊ {$countryLabel})\n{$place->description}"
                            .($foodText !== '' ? "\n  • အစားအစာ: {$foodText}" : '')
                            .($weatherText !== '' ? "\n  • ရာသီဥတု: {$weatherText}" : '')
                            .$pairLine,
                        'ko' => "📍 {$place->place_name} ({$cityName}, {$countryLabel})\n{$place->description}"
                            .($foodText !== '' ? "\n  • 대표 음식: {$foodText}" : '')
                            .($weatherText !== '' ? "\n  • 날씨/계절: {$weatherText}" : '')
                            .$pairLine,
                        default => "📍 {$place->place_name} ({$cityName}, {$countryLabel})\n{$place->description}"
                            .($foodText !== '' ? "\n  • Local Food: {$foodText}" : '')
                            .($weatherText !== '' ? "\n  • Weather: {$weatherText}" : '')
                            .$pairLine,
                    };
                }
            }

            if ($this->matchesTopic($normalized, ['food', 'dish', 'eat', 'cuisine', 'mohinga', 'bibimbap', 'အစားအစာ', 'မုန့်ဟင်းခါး', '음식', '맛집'])) {
                $paragraphs[] = match ($locale) {
                    'my' => "🍜 မြန်မာနှင့် တောင်ကိုရီးယား အထင်ကရ အစားအစာများ -\n• မြန်မာ: ရန်ကုန် မုန့်ဟင်းခါးနှင့် လက်ဖက်သုပ်၊ အင်းလေး ရှမ်းခေါက်ဆွဲနှင့် ငါးထမင်းနယ်၊ ငပလီ ပင်လယ်စာကင်။\n• တောင်ကိုရီးယား: ဆိုးလ် နန်းတွင်းဟင်းလျာနှင့် ဘီဘင်ဘပ် (Bibimbap)၊ ဘူဆန် မီလ်မြောင်ခေါက်ဆွဲအေးနှင့် လတ်ဆတ်သော ပင်လယ်စာ၊ ဂျယ်ဂျူး ဝက်နက်သားကင် (Black Pork) နှင့် ဂျောင်းဂျူ ဟွမ်နမ်မုန့်။",
                    'ko' => "🍜 미얀마 & 한국 대표 음식 가이드:\n• 미얀마: 양곤 모힝가(쌀국수)와 라펫톳(찻잎 샐러드), 인레 호수 샨 누들, 응아팔리 해산물 구이.\n• 한국: 서울 궁중음식과 비빔밥, 부산 밀면과 자갈치 활어회, 제주 흑돼지 구이와 전복죽, 경주 황남빵.",
                    default => "🍜 Signature Foods in Myanmar & South Korea:\n• Myanmar: Yangon Mohinga & Tea Leaf Salad (Laphet Thoke), Inle Shan Noodles & fish rice, Ngapali grilled seafood.\n• South Korea: Seoul royal cuisine & Bibimbap, Busan Milmyeon wheat noodles & Jagalchi seafood, Jeju Black Pork BBQ, and Gyeongju Hwangnam pastry.",
                };
            }

            if ($this->matchesTopic($normalized, ['season', 'weather', 'climate', 'when', 'best time', 'month', 'ရာသီဥတု', 'ရာသီ', 'ဘယ်အချိန်', '날씨', '계절', '시기'])) {
                $paragraphs[] = match ($locale) {
                    'my' => "🌤️ အကောင်းဆုံး ခရီးသွားရာသီများ -\n• မြန်မာ: နိုဝင်ဘာလမှ ဖေဖော်ဝါရီလအထိ (ဆောင်းရာသီ/ခြောက်သွေ့ရာသီ) သည် ပုဂံ၊ ရန်ကုန်၊ မန္တလေးနှင့် ငပလီသို့ သွားရောက်ရန် အကောင်းဆုံးဖြစ်ပြီး ကလောနှင့် အင်းလေးသည် တစ်နှစ်ပတ်လုံး အေးမြပါသည်။\n• တောင်ကိုရီးယား: ဧပြီလမှ ဇွန်လ (နွေဦး ချယ်ရီပန်းပွင့်ချိန်) နှင့် စက်တင်ဘာလမှ နိုဝင်ဘာလ (ဆောင်းဦး သစ်ရွက်ဝါချိန်) တို့သည် အသင့်တော်ဆုံး ဖြစ်ပါသည်။",
                    'ko' => "🌤️ 추천 여행 계절 비교:\n• 미얀마: 11월~2월 건기가 바간, 양곤, 만달레이, 응아팔리 해변 여행에 가장 좋으며, 인레 호수와 칼로는 연중 선선합니다.\n• 한국: 봄(4월~6월 벚꽃 시즌)과 가을(9월~11월 설악산·경주·서울 단풍 시즌)이 가장 쾌적합니다.",
                    default => "🌤️ Best Travel Seasons:\n• Myanmar: November to February (cool dry season) is ideal for Bagan, Yangon, Mandalay, and Ngapali Beach, while highland Kalaw and Inle Lake stay pleasantly cool year-round.\n• South Korea: Spring (April–June for cherry blossoms) and Autumn (September–November for vibrant foliage in Seoraksan, Gyeongju, and Seoul) offer the best weather.",
                };
            }

            if ($this->matchesTopic($normalized, ['tour', 'package', 'booking', 'price', 'ခရီးစဉ်', 'ဘွတ်ကင်', '투어', '예약'])) {
                $tourCount = Schema::hasTable('tours') ? Tour::query()->where('is_published', true)->count() : 10;
                $paragraphs[] = match ($locale) {
                    'my' => "🗺️ ခရီးစဉ်ပက်ကေ့ချ်များ ({$tourCount} ခု) -\nKM Explore ၏ 'ခရီးစဉ်' (Tours) စာမျက်နှာတွင် တစ်ရက်တာ ခရီးစဉ်များနှင့် မြို့စုံပေါင်းစပ် ခရီးစဉ်များကို ကြည့်ရှုပြီး ကြိုတင်ငွေပေးချေရန် မလိုဘဲ Booking Request ပေးပို့နိုင်ပါသည်။",
                    'ko' => "🗺️ 투어 패키지 안내 (총 {$tourCount}개):\n'투어' 페이지에서 미얀마(MMK) 및 한국(KRW) 일일 투어와 다중 도시 번들 일정을 확인하고 사전 결제 없이 예약 요청을 제출하실 수 있습니다.",
                    default => "🗺️ Tour Packages ({$tourCount} available):\nBrowse single-day and multi-stop bundle itineraries on our Tours page. Signed-in travelers can submit a pending booking request with no upfront payment.",
                };
            }

            if ($paragraphs === []) {
                $kbLines = $this->retrieveStaticKnowledge($keywords);
                if ($kbLines !== []) {
                    $paragraphs[] = match ($locale) {
                        'my' => "KM Explore လမ်းညွှန် အချက်အလက်များ -\n".implode("\n", $kbLines),
                        'ko' => "KM Explore 여행 가이드 정보:\n".implode("\n", $kbLines),
                        default => "Here are relevant notes from the KM Explore guide:\n".implode("\n", $kbLines),
                    };
                } else {
                    $paragraphs[] = match ($locale) {
                        'my' => "မြန်မာနှင့် တောင်ကိုရီးယားရှိ နေရာအမည်များ (ဥပမာ - ပုဂံ၊ ရွှေတိဂုံ၊ အင်းလေး၊ ဆိုးလ်၊ ဘူဆန်၊ ဂျယ်ဂျူး)၊ အစားအစာ သို့မဟုတ် ရာသီဥတုများကို ထည့်သွင်းမေးမြန်းကြည့်ပါ။",
                        'ko' => "바간, 쉐다곤, 인레 호수, 서울, 부산, 경주, 제주 등 궁금한 여행지 이름이나 음식·날씨 키워드를 입력해 보세요.",
                        default => "Try asking about specific destinations like Bagan, Shwedagon, Inle Lake, Seoul, Busan, Gyeongju, or Jeju, or ask about signature foods and best travel seasons!",
                    };
                }
            }

            return implode("\n\n", array_slice($paragraphs, 0, 3));
        } finally {
            app()->setLocale($previousLocale);
        }
    }

    /**
     * Dynamic Query: Fetch up to 2 matching rows from `places` table (with city & curated comparison note).
     *
     * @param  array<int, string>  $keywords
     * @param  array<int, string>  $matchedSlugs
     * @return array<int, string>
     */
    protected function retrieveDynamicPlaces(array $keywords, array $matchedSlugs): array
    {
        $places = $this->findMatchingPlaceModels($keywords, $matchedSlugs);

        $lines = [];
        foreach ($places as $place) {
            $cityName = $place->city?->city_name ?? '';
            $countryName = $place->country?->label() ?? (string) $place->getRawOriginal('country');
            $desc = Str::limit(trim((string) $place->description), 160);
            $food = trim((string) ($place->featured_food ?: $place->food_info));
            $weather = Str::limit(trim((string) $place->weather_info), 90);

            $pairSummary = '';
            if (Schema::hasTable('place_comparisons')) {
                $pair = PlaceComparison::query()
                    ->with(['placeA', 'placeB'])
                    ->where(function ($query) use ($place) {
                        $query->where('place_a_id', $place->id)
                            ->orWhere('place_b_id', $place->id);
                    })
                    ->orderByDesc('is_featured')
                    ->first();

                if ($pair !== null) {
                    $counterpart = $pair->oppositePlace($place)?->place_name;
                    $pairSummary = sprintf(
                        ' | Compare Pair: %s (%s)',
                        $pair->comparison_title,
                        $counterpart ?? 'Counterpart'
                    );
                }
            }

            $lines[] = sprintf(
                '- %s (%s, %s, slug: %s): %s%s%s%s',
                $place->place_name,
                $cityName,
                $countryName,
                $place->slug,
                $desc,
                $food !== '' ? ' | Food: '.Str::limit($food, 80) : '',
                $weather !== '' ? ' | Weather: '.$weather : '',
                $pairSummary
            );
        }

        return $lines;
    }

    /**
     * @param  array<int, string>  $keywords
     * @param  array<int, string>  $matchedSlugs
     * @return Collection<int, Place>
     */
    protected function findMatchingPlaceModels(array $keywords, array $matchedSlugs): Collection
    {
        if (! Schema::hasTable('places') || ($keywords === [] && $matchedSlugs === [])) {
            return collect();
        }

        return Place::query()
            ->with('city')
            ->where(function ($builder) use ($keywords, $matchedSlugs) {
                if ($matchedSlugs !== []) {
                    $builder->orWhereIn('slug', $matchedSlugs);
                }

                foreach ($keywords as $keyword) {
                    $like = '%'.$keyword.'%';
                    $builder->orWhere('place_name', 'like', $like)
                        ->orWhere('slug', 'like', $like)
                        ->orWhere('country', 'like', $like)
                        ->orWhere('description', 'like', $like)
                        ->orWhere('food_info', 'like', $like)
                        ->orWhere('featured_food', 'like', $like)
                        ->orWhere('weather_info', 'like', $like)
                        ->orWhere('culture_info', 'like', $like)
                        ->orWhereHas('city', fn ($cityQuery) => $cityQuery->where('city_name', 'like', $like));
                }
            })
            ->limit(2)
            ->get();
    }

    /**
     * Static Query: Fetch up to 2 matching text chunks from `knowledge_bases` table.
     *
     * @param  array<int, string>  $keywords
     * @return array<int, string>
     */
    protected function retrieveStaticKnowledge(array $keywords): array
    {
        if (! Schema::hasTable('knowledge_bases')) {
            return [];
        }

        $query = KnowledgeBase::query()->where('is_active', true);

        if ($keywords !== []) {
            $query->where(function ($builder) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $like = '%'.$keyword.'%';
                    $builder->orWhere('title', 'like', $like)
                        ->orWhere('keywords', 'like', $like)
                        ->orWhere('category', 'like', $like)
                        ->orWhere('content', 'like', $like);
                }
            });
        }

        $chunks = $query->limit(2)->get();

        if ($chunks->isEmpty()) {
            $chunks = KnowledgeBase::query()
                ->where('is_active', true)
                ->orderBy('id')
                ->limit(2)
                ->get();
        }

        $lines = [];
        foreach ($chunks as $chunk) {
            $lines[] = sprintf(
                '- %s [%s]: %s',
                $chunk->title,
                $chunk->category,
                Str::limit(trim((string) $chunk->content), 240)
            );
        }

        return $lines;
    }

    /**
     * Extract up to 6 meaningful search tokens from a user prompt across EN/MY/KO.
     *
     * @return array<int, string>
     */
    protected function extractKeywords(string $userQuery): array
    {
        $normalized = mb_strtolower(trim($userQuery), 'UTF-8');
        if ($normalized === '') {
            return [];
        }

        $parts = preg_split('/[\s,\.\?\!\:\;\-\(\)\[\]\"\'\/\&]+/u', $normalized) ?: [];

        $stopWords = [
            'the', 'and', 'for', 'with', 'about', 'what', 'where', 'when', 'how', 'can', 'you',
            'tell', 'me', 'please', 'are', 'is', 'in', 'to', 'of', 'from', 'compare', 'vs', 'between',
            'best', 'travel', 'signature', 'foods', 'seasons',
            '가', '이', '은', '는', '을', '를', '에', '에서', '와', '과', '의', '좀', '알려주세요', '비교하기',
            'က', 'ကို', 'မှာ', 'နှင့်', 'အကြောင်း', 'ပြောပြပါ', 'သိချင်ပါတယ်', 'နှိုင်းယှဉ်ချက်',
        ];

        $filtered = [];
        foreach ($parts as $token) {
            $token = trim($token);
            $token = preg_replace('/(နှင့်|မှာ|ကို|က|၏|과|와|은|는|이|가|을|를)$/u', '', $token) ?? $token;
            if (mb_strlen($token, 'UTF-8') < 2 || in_array($token, $stopWords, true)) {
                continue;
            }
            $filtered[] = $token;
        }

        return array_slice(array_values(array_unique($filtered)), 0, 6);
    }

    /**
     * Match Burmese (`my`) and Korean (`ko`) catalog translations back to canonical place slugs.
     *
     * @param  array<int, string>  $keywords
     * @return array<int, string>
     */
    protected function resolveLocalizedPlaceSlugs(array $keywords): array
    {
        if ($keywords === []) {
            return [];
        }

        $matchedSlugs = [];

        foreach (['en', 'my', 'ko'] as $locale) {
            $placesCatalog = trans('catalog.places', [], $locale);
            if (! is_array($placesCatalog)) {
                continue;
            }

            foreach ($placesCatalog as $slug => $fields) {
                if (! is_array($fields)) {
                    continue;
                }

                $haystack = mb_strtolower(implode(' ', array_filter(array_map('strval', $fields))), 'UTF-8');
                foreach ($keywords as $keyword) {
                    if (str_contains($haystack, $keyword)) {
                        $matchedSlugs[] = (string) $slug;
                        break;
                    }
                }
            }
        }

        return array_values(array_unique($matchedSlugs));
    }

    protected function detectReplyLocale(string $text, string $fallbackLocale): string
    {
        if (preg_match('/\p{Myanmar}/u', $text)) {
            return 'my';
        }

        if (preg_match('/\p{Hangul}/u', $text)) {
            return 'ko';
        }

        return in_array($fallbackLocale, ['en', 'my', 'ko'], true) ? $fallbackLocale : 'en';
    }

    protected function isGreeting(string $normalized): bool
    {
        $greetings = [
            'hi', 'hello', 'hey', 'mingalaba', 'annyeong', 'help',
            'မင်္ဂလာပါ', 'ဟိုင်း', 'နေကောင်းလား', 'ဘာတွေမေးလို့ရလဲ',
            '안녕하세요', '안녕', '반갑습니다', '도움말',
        ];

        return in_array($normalized, $greetings, true);
    }

    /**
     * @param  array<int, string>  $terms
     */
    protected function matchesTopic(string $normalized, array $terms): bool
    {
        foreach ($terms as $term) {
            if (str_contains($normalized, $term)) {
                return true;
            }
        }

        return false;
    }
}
