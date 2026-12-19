<?php

use App\Models\AiSetting;
use App\Models\KnowledgeBase;
use App\Models\User;
use App\Services\AI\AiManager;
use App\Services\AI\ContextRetrieverService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

test('public layout renders the floating chatbot widget', function () {
    $this->get(route('welcome'))
        ->assertOk()
        ->assertSee('id="svChatbot"', false)
        ->assertSee('id="svChatbotLauncher"', false)
        ->assertSee(route('chatbot.message'), false);
});

test('context retriever combines mysql places and knowledge base chunks under token budget', function () {
    $this->seed(DatabaseSeeder::class);

    /** @var ContextRetrieverService $retriever */
    $retriever = app(ContextRetrieverService::class);

    $context = $retriever->retrieveContext('Tell me about Shwedagon Pagoda food and temple etiquette');

    expect($context)
        ->toContain('[PLACES]')
        ->toContain('Shwedagon Pagoda')
        ->toContain('[KNOWLEDGE_BASE]')
        ->and(mb_strlen($context))->toBeLessThanOrEqual(ContextRetrieverService::MAX_CONTEXT_CHARS);

    // Also matches Burmese keyword queries to canonical places
    $myContext = $retriever->retrieveContext('ရွှေတိဂုံ');
    expect($myContext)->toContain('shwedagon-pagoda');
});

test('chatbot endpoint dispatches to gemini provider and returns expected json contract', function () {
    $this->seed(DatabaseSeeder::class);

    AiSetting::query()->where('provider', 'gemini')->update([
        'api_key' => 'test-gemini-key',
        'model_name' => 'gemini-3.8-flash',
        'is_active' => true,
    ]);
    app(AiManager::class)->clearCache();

    Http::fake([
        'https://generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            ['text' => 'Bagan and Gyeongju are both open-air royal heritage capitals.'],
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $this->postJson(route('chatbot.message'), [
        'message' => 'Compare Bagan and Gyeongju',
    ])
        ->assertOk()
        ->assertExactJson([
            'reply' => 'Bagan and Gyeongju are both open-air royal heritage capitals.',
            'provider_used' => 'gemini',
        ]);
});

test('admin can switch active provider to openai and bust cache for runtime dispatch', function () {
    $this->seed(DatabaseSeeder::class);
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.ai-settings.index'))
        ->assertOk()
        ->assertSee('Google Gemini Configuration')
        ->assertSee('OpenAI ChatGPT Configuration');

    $this->actingAs($admin)
        ->put(route('admin.ai-settings.update'), [
            'active_provider' => 'openai',
            'providers' => [
                'gemini' => [
                    'model_name' => 'gemini-3.8-flash',
                    'api_key' => '',
                    'temperature' => 0.30,
                    'max_tokens' => 400,
                ],
                'openai' => [
                    'model_name' => 'gpt-4o',
                    'api_key' => 'sk-test-openai-key-12345',
                    'temperature' => 0.40,
                    'max_tokens' => 350,
                ],
            ],
        ])
        ->assertRedirect(route('admin.ai-settings.index'))
        ->assertSessionHas('success');

    expect(AiSetting::query()->where('provider', 'openai')->value('is_active'))->toBeTrue()
        ->and(AiSetting::query()->where('provider', 'gemini')->value('is_active'))->toBeFalse();

    Http::fake([
        'https://api.openai.com/v1/chat/completions' => Http::response([
            'choices' => [
                [
                    'message' => [
                        'content' => 'Mohinga in Yangon and Milmyeon in Busan are iconic local noodle dishes.',
                    ],
                ],
            ],
        ], 200),
    ]);

    $this->postJson(route('chatbot.message'), [
        'message' => 'What noodle dishes should I try in Yangon and Busan?',
    ])
        ->assertOk()
        ->assertExactJson([
            'reply' => 'Mohinga in Yangon and Milmyeon in Busan are iconic local noodle dishes.',
            'provider_used' => 'openai',
        ]);
});

test('admin can add and delete knowledge base chunks', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.ai-settings.knowledge.store'), [
            'title' => 'Incheon Airport Transit Notes',
            'category' => 'logistics',
            'keywords' => 'incheon, arex, train, seoul',
            'content' => 'AREX Express Train connects Incheon International Airport to Seoul Station in 43 minutes.',
        ])
        ->assertRedirect(route('admin.ai-settings.index'));

    $kb = KnowledgeBase::query()->where('slug', 'incheon-airport-transit-notes')->first();
    expect($kb)->not->toBeNull();

    $this->actingAs($admin)
        ->delete(route('admin.ai-settings.knowledge.destroy', $kb))
        ->assertRedirect(route('admin.ai-settings.index'));

    expect(KnowledgeBase::query()->where('slug', 'incheon-airport-transit-notes')->exists())->toBeFalse();
});

test('chatbot works naturally without an api key using local rag synthesis in english and burmese', function () {
    $this->seed(DatabaseSeeder::class);

    AiSetting::query()->update(['api_key' => null]);
    app(AiManager::class)->clearCache();

    $enResponse = $this->postJson(route('chatbot.message'), [
        'message' => 'Compare Bagan and Gyeongju',
    ])->assertOk();

    expect($enResponse->json('reply'))
        ->toContain('Bagan')
        ->toContain('Gyeongju')
        ->not->toContain('[PLACES]')
        ->not->toContain('[KNOWLEDGE_BASE]');

    $myResponse = $this->postJson(route('chatbot.message'), [
        'message' => 'ပုဂံ အကြောင်း ပြောပြပါ',
    ])->assertOk();

    expect($myResponse->json('reply'))
        ->toContain('ပုဂံ')
        ->not->toContain('[PLACES]')
        ->not->toContain('[KNOWLEDGE_BASE]');
});

test('login screen renders inline field error and floating toast container when credentials fail', function () {
    $response = $this->from(route('login'))->post(route('login.store'), [
        'email' => 'wrong@example.com',
        'password' => 'invalid-password',
    ]);

    $response->assertRedirect(route('login'));

    $followUp = $this->followRedirects($response);
    $followUp->assertOk()
        ->assertSee('field-input--error', false)
        ->assertSee('class="auth-alert"', false)
        ->assertSee('toast-container position-fixed bottom-0 end-0', false);
});

test('logged in user chat history persists across page reloads and can be cleared', function () {
    $this->seed(DatabaseSeeder::class);
    $user = User::factory()->create();

    AiSetting::query()->update(['api_key' => null]);
    app(AiManager::class)->clearCache();

    $this->actingAs($user)
        ->postJson(route('chatbot.message'), [
            'message' => 'Compare Bagan and Gyeongju',
        ])
        ->assertOk();

    // Reloading the page renders both the user's question and the bot's reply from chat_messages
    $this->actingAs($user)
        ->get(route('welcome'))
        ->assertOk()
        ->assertSee('Compare Bagan and Gyeongju')
        ->assertSee('data-history-item="1"', false);

    // Clearing history removes the stored messages
    $this->actingAs($user)
        ->deleteJson(route('chatbot.clear'))
        ->assertOk()
        ->assertExactJson(['status' => 'cleared']);

    $this->actingAs($user)
        ->get(route('welcome'))
        ->assertOk()
        ->assertDontSee('data-history-item="1"', false);
});

test('masked api key stays compact for long openai project keys', function () {
    $setting = new AiSetting([
        'provider' => 'openai',
        'model_name' => 'gpt-4o-mini',
        'api_key' => 'sk-proj-' . str_repeat('A', 150) . 'WXYZ',
    ]);

    expect($setting->maskedApiKey())->toBe('sk-p••••••••WXYZ');
});


