<x-dashboard-layout
    :title="__('messages.ai_settings')"
    subtitle="Switch active LLM provider (Google Gemini vs OpenAI ChatGPT) and manage Hybrid RAG knowledge chunks."
    active="ai-settings"
>
    <section class="hero-panel p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div>
                <span class="hero-pill mb-3">
                    <i class="bi bi-robot"></i>
                    <span>AI Concierge · {{ strtoupper($activeSetting['provider'] ?? 'gemini') }} ({{ $activeSetting['model_name'] ?? '' }})</span>
                </span>
                <h1 class="page-title mb-2">{{ __('messages.ai_settings') }}</h1>
                <p class="page-subtitle mb-0">Switch active LLM provider (Google Gemini or OpenAI ChatGPT) and manage Hybrid RAG knowledge chunks.</p>
            </div>
        </div>
    </section>

    <form action="{{ route('admin.ai-settings.update') }}" method="POST" class="mb-5">
        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm mb-4" style="border-radius: 1rem;">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-2" style="color: var(--color-primary);">
                    <i class="bi bi-sliders me-2" style="color: var(--color-secondary);"></i>Active AI Provider Switch
                </h2>
                <p class="text-muted small mb-3">
                    Select which LLM provider handles incoming visitor questions on the KM Explore chatbot widget.
                </p>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="card h-100 p-3 border" style="border-radius: 0.75rem; cursor: pointer;">
                            <div class="form-check d-flex align-items-start gap-2 mb-0">
                                <input
                                    class="form-check-input mt-1"
                                    type="radio"
                                    name="active_provider"
                                    id="provider_gemini"
                                    value="gemini"
                                    @checked(old('active_provider', $gemini?->is_active ? 'gemini' : ($openai?->is_active ? 'openai' : 'gemini')) === 'gemini')
                                >
                                <div>
                                    <span class="fw-bold d-block" style="color: var(--color-primary);">
                                        Google Gemini
                                        @if ($gemini?->is_active)
                                            <span class="badge bg-success ms-1">Active</span>
                                        @endif
                                    </span>
                                    <span class="text-muted small d-block">
                                        Fast multimodal flash inference via Google Generative Language API (<code>gemini-3.8-flash</code>).
                                    </span>
                                </div>
                            </div>
                        </label>
                    </div>

                    <div class="col-md-6">
                        <label class="card h-100 p-3 border" style="border-radius: 0.75rem; cursor: pointer;">
                            <div class="form-check d-flex align-items-start gap-2 mb-0">
                                <input
                                    class="form-check-input mt-1"
                                    type="radio"
                                    name="active_provider"
                                    id="provider_openai"
                                    value="openai"
                                    @checked(old('active_provider', $openai?->is_active ? 'openai' : 'gemini') === 'openai')
                                >
                                <div>
                                    <span class="fw-bold d-block" style="color: var(--color-primary);">
                                        OpenAI ChatGPT
                                        @if ($openai?->is_active)
                                            <span class="badge bg-success ms-1">Active</span>
                                        @endif
                                    </span>
                                    <span class="text-muted small d-block">
                                        Flagship chat completions & reasoning via OpenAI REST API (<code>gpt-4o</code>).
                                    </span>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
                @error('active_provider')
                    <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row g-4 mb-4">
            {{-- Gemini Card --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem;">
                    <div class="card-body p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <h3 class="h6 fw-bold mb-0" style="color: var(--color-primary);">
                                <i class="bi bi-stars me-1" style="color: var(--color-secondary);"></i>Google Gemini Configuration
                            </h3>
                            @if ($gemini?->hasApiKey())
                                <span class="badge bg-light text-dark border text-truncate" style="max-width: 100%;">Key Stored ({{ $gemini->maskedApiKey() }})</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning-emphasis">No API Key (Local RAG Fallback)</span>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="gemini_model_name" class="form-label small fw-semibold">Model Name</label>
                            <input
                                type="text"
                                id="gemini_model_name"
                                name="providers[gemini][model_name]"
                                class="form-control @error('providers.gemini.model_name') is-invalid @enderror"
                                value="{{ old('providers.gemini.model_name', $gemini?->model_name ?? 'gemini-3.8-flash') }}"
                                required
                            >
                            <div class="form-text">Recommended: <code>gemini-3.8-flash</code> or <code>gemini-3.5-flash-lite</code></div>
                            @error('providers.gemini.model_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="gemini_api_key" class="form-label small fw-semibold">API Key</label>
                            <input
                                type="password"
                                id="gemini_api_key"
                                name="providers[gemini][api_key]"
                                class="form-control @error('providers.gemini.api_key') is-invalid @enderror"
                                placeholder="{{ $gemini?->hasApiKey() ? 'Leave blank to keep existing key' : 'Enter Google AI Studio API Key (AIza...)' }}"
                                autocomplete="new-password"
                            >
                            <div class="form-text">Encrypted at rest in <code>ai_settings</code>. Leave blank to keep current key.</div>
                            @error('providers.gemini.api_key')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label for="gemini_temperature" class="form-label small fw-semibold">Temperature (0.0 – 2.0)</label>
                                <input
                                    type="number"
                                    step="0.05"
                                    min="0"
                                    max="2"
                                    id="gemini_temperature"
                                    name="providers[gemini][temperature]"
                                    class="form-control @error('providers.gemini.temperature') is-invalid @enderror"
                                    value="{{ old('providers.gemini.temperature', $gemini?->temperature ?? 0.30) }}"
                                    required
                                >
                            </div>
                            <div class="col-sm-6">
                                <label for="gemini_max_tokens" class="form-label small fw-semibold">Max Output Tokens</label>
                                <input
                                    type="number"
                                    min="64"
                                    max="4096"
                                    id="gemini_max_tokens"
                                    name="providers[gemini][max_tokens]"
                                    class="form-control @error('providers.gemini.max_tokens') is-invalid @enderror"
                                    value="{{ old('providers.gemini.max_tokens', $gemini?->max_tokens ?? 400) }}"
                                    required
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- OpenAI Card --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem;">
                    <div class="card-body p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <h3 class="h6 fw-bold mb-0" style="color: var(--color-primary);">
                                <i class="bi bi-cpu me-1" style="color: var(--color-secondary);"></i>OpenAI ChatGPT Configuration
                            </h3>
                            @if ($openai?->hasApiKey())
                                <span class="badge bg-light text-dark border text-truncate" style="max-width: 100%;">Key Stored ({{ $openai->maskedApiKey() }})</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning-emphasis">No API Key (Local RAG Fallback)</span>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="openai_model_name" class="form-label small fw-semibold">Model Name</label>
                            <input
                                type="text"
                                id="openai_model_name"
                                name="providers[openai][model_name]"
                                class="form-control @error('providers.openai.model_name') is-invalid @enderror"
                                value="{{ old('providers.openai.model_name', $openai?->model_name ?? 'gpt-4o') }}"
                                required
                            >
                            <div class="form-text">Recommended: <code>gpt-4o</code> (flagship quality) or <code>gpt-4o-mini</code> (budget/fast)</div>
                            @error('providers.openai.model_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="openai_api_key" class="form-label small fw-semibold">API Key</label>
                            <input
                                type="password"
                                id="openai_api_key"
                                name="providers[openai][api_key]"
                                class="form-control @error('providers.openai.api_key') is-invalid @enderror"
                                placeholder="{{ $openai?->hasApiKey() ? 'Leave blank to keep existing key' : 'Enter OpenAI API Key (sk-...)' }}"
                                autocomplete="new-password"
                            >
                            <div class="form-text">Encrypted at rest in <code>ai_settings</code>. Leave blank to keep current key.</div>
                            @error('providers.openai.api_key')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label for="openai_temperature" class="form-label small fw-semibold">Temperature (0.0 – 2.0)</label>
                                <input
                                    type="number"
                                    step="0.05"
                                    min="0"
                                    max="2"
                                    id="openai_temperature"
                                    name="providers[openai][temperature]"
                                    class="form-control @error('providers.openai.temperature') is-invalid @enderror"
                                    value="{{ old('providers.openai.temperature', $openai?->temperature ?? 0.30) }}"
                                    required
                                >
                            </div>
                            <div class="col-sm-6">
                                <label for="openai_max_tokens" class="form-label small fw-semibold">Max Output Tokens</label>
                                <input
                                    type="number"
                                    min="64"
                                    max="4096"
                                    id="openai_max_tokens"
                                    name="providers[openai][max_tokens]"
                                    class="form-control @error('providers.openai.max_tokens') is-invalid @enderror"
                                    value="{{ old('providers.openai.max_tokens', $openai?->max_tokens ?? 400) }}"
                                    required
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-brand px-4 py-2">
                <i class="bi bi-check2-circle me-2"></i>{{ __('messages.save_changes') }}
            </button>
        </div>
    </form>

    {{-- Hybrid RAG Static Knowledge Base Management --}}
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm" style="border-radius: 1rem;">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-2" style="color: var(--color-primary);">
                        <i class="bi bi-journal-plus me-2" style="color: var(--color-secondary);"></i>Add RAG Knowledge Chunk
                    </h2>
                    <p class="text-muted small mb-3">
                        <code>ContextRetrieverService</code> combines up to 2 matching <code>places</code> rows with up to 2 chunks from <code>knowledge_bases</code> (&lt; 500 tokens total).
                    </p>

                    <form action="{{ route('admin.ai-settings.knowledge.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="kb_title" class="form-label small fw-semibold">Title</label>
                            <input type="text" id="kb_title" name="title" class="form-control" required maxlength="180" placeholder="e.g., Visa & Entry Notes">
                        </div>
                        <div class="mb-3">
                            <label for="kb_category" class="form-label small fw-semibold">Category</label>
                            <input type="text" id="kb_category" name="category" class="form-control" required maxlength="60" value="general">
                        </div>
                        <div class="mb-3">
                            <label for="kb_keywords" class="form-label small fw-semibold">Keywords (comma-separated, EN/MY/KO)</label>
                            <input type="text" id="kb_keywords" name="keywords" class="form-control" maxlength="500" placeholder="visa, entry, airport, ဗီဇာ, 비자">
                        </div>
                        <div class="mb-3">
                            <label for="kb_content" class="form-label small fw-semibold">Compact Knowledge Content</label>
                            <textarea id="kb_content" name="content" rows="4" class="form-control" required maxlength="1500" placeholder="Keep concise (< 120 words) to minimize token consumption."></textarea>
                        </div>
                        <button type="submit" class="btn btn-brand w-100">
                            <i class="bi bi-plus-lg me-1"></i>Add Knowledge Chunk
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm" style="border-radius: 1rem;">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-3" style="color: var(--color-primary);">
                        <i class="bi bi-database-check me-2" style="color: var(--color-secondary);"></i>Static Knowledge Base Chunks ({{ $knowledgeBases->count() }})
                    </h2>

                    @if ($knowledgeBases->isEmpty())
                        <p class="text-muted small mb-0">No static knowledge chunks yet. Run <code>php artisan db:seed --class=AiSeeder</code> or add one on the left.</p>
                    @else
                        <div class="vstack gap-3">
                            @foreach ($knowledgeBases as $kb)
                                <div class="p-3 border rounded-3 bg-light-subtle">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <div>
                                            <span class="fw-bold small" style="color: var(--color-primary);">{{ $kb->title }}</span>
                                            <span class="badge bg-secondary-subtle text-secondary-emphasis ms-1">{{ $kb->category }}</span>
                                        </div>
                                        <form action="{{ route('admin.ai-settings.knowledge.destroy', $kb) }}" method="POST" onsubmit="return confirm('Delete this knowledge base chunk?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" aria-label="Delete knowledge chunk">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <p class="small text-muted mb-1">{{ $kb->content }}</p>
                                    @if ($kb->keywords)
                                        <div class="small text-secondary" style="font-size: 0.75rem;">
                                            <i class="bi bi-tags me-1"></i>{{ $kb->keywords }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
