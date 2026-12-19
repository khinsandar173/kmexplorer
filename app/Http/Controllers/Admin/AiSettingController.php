<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateAiSettingRequest;
use App\Models\AiSetting;
use App\Models\KnowledgeBase;
use App\Services\AI\AiManager;
use App\Services\AI\Providers\GeminiProvider;
use App\Services\AI\Providers\OpenAiProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AiSettingController extends Controller
{
    public function __construct(
        protected AiManager $aiManager,
    ) {}

    public function index(): View
    {
        $this->ensureDefaultsExist();

        $settings = AiSetting::query()
            ->get()
            ->keyBy('provider');

        $knowledgeBases = KnowledgeBase::query()
            ->orderBy('id')
            ->get();

        return view('admin.ai-settings.index', [
            'gemini' => $settings->get(AiSetting::PROVIDER_GEMINI),
            'openai' => $settings->get(AiSetting::PROVIDER_OPENAI),
            'activeSetting' => $this->aiManager->getActiveSetting(),
            'knowledgeBases' => $knowledgeBases,
        ]);
    }

    public function update(UpdateAiSettingRequest $request): RedirectResponse
    {
        $this->ensureDefaultsExist();

        $validated = $request->validated();
        $activeProvider = $validated['active_provider'];

        DB::transaction(function () use ($validated, $activeProvider) {
            foreach ([AiSetting::PROVIDER_GEMINI, AiSetting::PROVIDER_OPENAI] as $providerKey) {
                $providerInput = $validated['providers'][$providerKey] ?? [];
                /** @var AiSetting $setting */
                $setting = AiSetting::query()->firstOrNew(['provider' => $providerKey]);

                $setting->model_name = trim((string) $providerInput['model_name']);
                $setting->temperature = (float) $providerInput['temperature'];
                $setting->max_tokens = (int) $providerInput['max_tokens'];
                $setting->is_active = ($providerKey === $activeProvider);

                $newKey = trim((string) ($providerInput['api_key'] ?? ''));
                if ($newKey !== '') {
                    $setting->api_key = $newKey;
                }

                $setting->save();
            }
        });

        $this->aiManager->clearCache();

        return redirect()
            ->route('admin.ai-settings.index')
            ->with('success', __('messages.ai_settings_saved', ['provider' => strtoupper($activeProvider)]));
    }

    public function storeKnowledge(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:60'],
            'keywords' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string', 'max:1500'],
        ]);

        $baseSlug = Str::slug($validated['title']) ?: 'kb-chunk';
        $slug = $baseSlug;
        $counter = 2;

        while (KnowledgeBase::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter++;
        }

        KnowledgeBase::query()->create([
            'slug' => $slug,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'keywords' => $validated['keywords'] ?? '',
            'content' => $validated['content'],
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.ai-settings.index')
            ->with('success', __('messages.kb_entry_created'));
    }

    public function destroyKnowledge(KnowledgeBase $knowledgeBase): RedirectResponse
    {
        $knowledgeBase->delete();

        return redirect()
            ->route('admin.ai-settings.index')
            ->with('success', __('messages.kb_entry_deleted'));
    }

    protected function ensureDefaultsExist(): void
    {
        if (! AiSetting::query()->where('provider', AiSetting::PROVIDER_GEMINI)->exists()) {
            AiSetting::query()->create([
                'provider' => AiSetting::PROVIDER_GEMINI,
                'model_name' => GeminiProvider::DEFAULT_MODEL,
                'api_key' => env('GEMINI_API_KEY'),
                'is_active' => ! AiSetting::query()->where('is_active', true)->exists(),
                'temperature' => 0.30,
                'max_tokens' => 400,
            ]);
        }

        if (! AiSetting::query()->where('provider', AiSetting::PROVIDER_OPENAI)->exists()) {
            AiSetting::query()->create([
                'provider' => AiSetting::PROVIDER_OPENAI,
                'model_name' => OpenAiProvider::DEFAULT_MODEL,
                'api_key' => env('OPENAI_API_KEY'),
                'is_active' => false,
                'temperature' => 0.30,
                'max_tokens' => 400,
            ]);
        }
    }
}
