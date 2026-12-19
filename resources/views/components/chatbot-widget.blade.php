@php
    $isAuthenticated = auth()->check();
    $historyMessages = collect();

    if ($isAuthenticated && \Illuminate\Support\Facades\Schema::hasTable('chat_messages')) {
        $historyMessages = \App\Models\ChatMessage::query()
            ->where('user_id', auth()->id())
            ->latest('id')
            ->limit(40)
            ->get()
            ->reverse()
            ->values();
    }
@endphp
<div
    class="sv-chatbot"
    id="svChatbot"
    data-endpoint="{{ route('chatbot.message') }}"
    data-clear-endpoint="{{ $isAuthenticated ? route('chatbot.clear') : '' }}"
    data-authenticated="{{ $isAuthenticated ? '1' : '0' }}"
>
    {{-- Expandable Chat Panel --}}
    <div
        class="sv-chatbot__panel"
        id="svChatbotPanel"
        role="dialog"
        aria-modal="false"
        aria-labelledby="svChatbotTitle"
        hidden
    >
        <div class="sv-chatbot__header">
            <div class="sv-chatbot__brand">
                <span class="sv-chatbot__avatar" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 16 16" fill="currentColor">
                        <path d="M7.657 6.247c.11-.33.576-.33.686 0l.645 1.937a2.89 2.89 0 0 0 1.829 1.828l1.936.645c.33.11.33.576 0 .686l-1.937.645a2.89 2.89 0 0 0-1.828 1.829l-.645 1.936a.361.361 0 0 1-.686 0l-.645-1.937a2.89 2.89 0 0 0-1.828-1.828l-1.937-.645a.361.361 0 0 1 0-.686l1.937-.645a2.89 2.89 0 0 0 1.828-1.828zM3.794 1.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387A1.73 1.73 0 0 0 4.593 5.69l-.387 1.162a.217.217 0 0 1-.412 0L3.407 5.69A1.73 1.73 0 0 0 2.31 4.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387A1.73 1.73 0 0 0 3.407 2.31zM10.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.16 1.16 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.16 1.16 0 0 0-.732-.732L9.1 2.137a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732z"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <h2 class="sv-chatbot__title text-truncate" id="svChatbotTitle">{{ __('messages.chatbot_title') }}</h2>
                    <p class="sv-chatbot__subtitle text-truncate">{{ __('messages.chatbot_subtitle') }}</p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-1 flex-shrink-0">
                @if ($isAuthenticated)
                    <button
                        type="button"
                        class="sv-chatbot__close"
                        id="svChatbotClear"
                        title="{{ __('messages.chatbot_clear') }}"
                        aria-label="{{ __('messages.chatbot_clear') }}"
                        @if ($historyMessages->isEmpty()) hidden @endif
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                            <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5"/>
                        </svg>
                    </button>
                @endif
                <button
                    type="button"
                    class="sv-chatbot__close"
                    id="svChatbotClose"
                    aria-label="{{ __('messages.chatbot_close') }}"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                        <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="sv-chatbot__messages" id="svChatbotMessages" aria-live="polite" data-welcome="{{ __('messages.chatbot_welcome') }}">
            <div class="sv-chatbot__msg sv-chatbot__msg--bot">
                <div class="sv-chatbot__bubble">{{ __('messages.chatbot_welcome') }}</div>
            </div>
            @foreach ($historyMessages as $chatItem)
                <div class="sv-chatbot__msg sv-chatbot__msg--{{ $chatItem->role === 'user' ? 'user' : 'bot' }}" data-history-item="1">
                    <div class="sv-chatbot__bubble">{{ $chatItem->message }}</div>
                    @if ($chatItem->role === 'bot' && $chatItem->provider_used)
                        <span class="sv-chatbot__meta">AI · {{ strtoupper($chatItem->provider_used) }}</span>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="sv-chatbot__chips" id="svChatbotChips">
            <button type="button" class="sv-chatbot__chip" data-prompt="{{ __('messages.chatbot_chip_compare') }}">
                {{ __('messages.chatbot_chip_compare') }}
            </button>
            <button type="button" class="sv-chatbot__chip" data-prompt="{{ __('messages.chatbot_chip_food') }}">
                {{ __('messages.chatbot_chip_food') }}
            </button>
            <button type="button" class="sv-chatbot__chip" data-prompt="{{ __('messages.chatbot_chip_season') }}">
                {{ __('messages.chatbot_chip_season') }}
            </button>
        </div>

        <form class="sv-chatbot__form" id="svChatbotForm" autocomplete="off">
            <label for="svChatbotInput" class="visually-hidden">{{ __('messages.chatbot_placeholder') }}</label>
            <input
                type="text"
                id="svChatbotInput"
                class="sv-chatbot__input"
                placeholder="{{ __('messages.chatbot_placeholder') }}"
                maxlength="500"
                required
            >
            <button
                type="submit"
                class="sv-chatbot__send"
                id="svChatbotSend"
                aria-label="{{ __('messages.chatbot_send') }}"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                    <path d="M15.964.686a.5.5 0 0 0-.65-.65L.767 5.855H.766l-.452.18a.5.5 0 0 0-.082.887l.41.26.001.002 4.995 3.178 3.178 4.995.002.002.26.41a.5.5 0 0 0 .886-.083zm-1.833 1.89L6.637 10.07l-.215-.338a.5.5 0 0 0-.154-.154l-.338-.215 7.494-7.494 1.178-.471z"/>
                </svg>
            </button>
        </form>
    </div>

    {{-- Floating Chat Bubble Button --}}
    <button
        type="button"
        class="sv-chatbot__launcher"
        id="svChatbotLauncher"
        aria-expanded="false"
        aria-controls="svChatbotPanel"
        aria-label="{{ __('messages.chatbot_open') }}"
    >
        <span class="sv-chatbot__launcher-badge">AI</span>
        <svg class="sv-chatbot__launcher-icon sv-chatbot__launcher-icon--chat" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
            <path d="M16 8c0 3.866-3.582 7-8 7a9 9 0 0 1-2.347-.306c-.584.296-1.925.864-4.181 1.234-.2.032-.352-.176-.273-.362.354-.836.674-1.95.77-2.966C.744 11.37 0 9.76 0 8c0-3.866 3.582-7 8-7s8 3.134 8 7M5 8a1 1 0 1 0-2 0 1 1 0 0 0 2 0m4 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0m3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2"/>
        </svg>
        <svg class="sv-chatbot__launcher-icon sv-chatbot__launcher-icon--close" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
            <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
        </svg>
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const root = document.getElementById('svChatbot');
    if (!root) return;

    const endpoint = root.dataset.endpoint;
    const clearEndpoint = root.dataset.clearEndpoint || '';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const panel = document.getElementById('svChatbotPanel');
    const launcher = document.getElementById('svChatbotLauncher');
    const closeBtn = document.getElementById('svChatbotClose');
    const clearBtn = document.getElementById('svChatbotClear');
    const messagesEl = document.getElementById('svChatbotMessages');
    const form = document.getElementById('svChatbotForm');
    const input = document.getElementById('svChatbotInput');
    const sendBtn = document.getElementById('svChatbotSend');
    const chipsContainer = document.getElementById('svChatbotChips');
    const OPEN_STATE_KEY = 'sv_chatbot_open';

    function syncViewportClearance() {
        const navEl = document.querySelector('.km-navbar') || document.getElementById('navbar') || document.querySelector('.dashboard-topbar') || document.querySelector('.site-header');
        if (navEl) {
            const rect = navEl.getBoundingClientRect();
            if (rect.bottom > 0) {
                const clearancePx = Math.max(84, Math.ceil(rect.bottom + 12));
                root.style.setProperty('--sv-chatbot-header-clearance', clearancePx + 'px');
            }
        }
    }

    function setOpen(isOpen, skipFocus) {
        if (isOpen) {
            syncViewportClearance();
        }
        panel.hidden = !isOpen;
        launcher.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

        try {
            sessionStorage.setItem(OPEN_STATE_KEY, isOpen ? '1' : '0');
        } catch (e) {}

        if (isOpen) {
            messagesEl.scrollTop = messagesEl.scrollHeight;
            if (!skipFocus && window.matchMedia('(min-width: 768px)').matches) {
                setTimeout(() => input.focus(), 50);
            }
        }
    }

    window.addEventListener('resize', syncViewportClearance, { passive: true });
    window.addEventListener('scroll', syncViewportClearance, { passive: true });
    if (window.visualViewport) {
        window.visualViewport.addEventListener('resize', syncViewportClearance, { passive: true });
    }
    syncViewportClearance();

    try {
        if (sessionStorage.getItem(OPEN_STATE_KEY) === '1') {
            setOpen(true, true);
        }
    } catch (e) {}

    launcher.addEventListener('click', function () {
        setOpen(panel.hidden);
    });

    closeBtn.addEventListener('click', function () {
        setOpen(false);
    });

    if (clearBtn && clearEndpoint) {
        clearBtn.addEventListener('click', async function () {
            try {
                await fetch(clearEndpoint, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });
            } catch (e) {}

            messagesEl.querySelectorAll('[data-history-item]').forEach(el => el.remove());
            clearBtn.hidden = true;
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !panel.hidden) {
            setOpen(false);
        }
    });

    function appendMessage(role, text, metaText) {
        const wrapper = document.createElement('div');
        wrapper.className = 'sv-chatbot__msg sv-chatbot__msg--' + role;
        wrapper.setAttribute('data-history-item', '1');

        const bubble = document.createElement('div');
        bubble.className = 'sv-chatbot__bubble';
        bubble.textContent = text;
        wrapper.appendChild(bubble);

        if (metaText) {
            const meta = document.createElement('span');
            meta.className = 'sv-chatbot__meta';
            meta.textContent = metaText;
            wrapper.appendChild(meta);
        }

        messagesEl.appendChild(wrapper);
        messagesEl.scrollTop = messagesEl.scrollHeight;

        if (clearBtn) {
            clearBtn.hidden = false;
        }

        return wrapper;
    }

    function appendTypingIndicator() {
        const wrapper = document.createElement('div');
        wrapper.className = 'sv-chatbot__msg sv-chatbot__msg--bot';
        wrapper.innerHTML = '<div class="sv-chatbot__bubble"><div class="sv-chatbot__typing"><span></span><span></span><span></span></div></div>';
        messagesEl.appendChild(wrapper);
        messagesEl.scrollTop = messagesEl.scrollHeight;
        return wrapper;
    }

    async function sendPrompt(promptText) {
        const trimmed = (promptText || '').trim();
        if (!trimmed) return;

        appendMessage('user', trimmed);
        input.value = '';
        sendBtn.disabled = true;

        const typingEl = appendTypingIndicator();

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ message: trimmed }),
            });

            const data = await response.json();
            typingEl.remove();

            const reply = data.reply || 'Sorry, no response was returned.';
            const providerBadge = data.provider_used ? ('AI · ' + String(data.provider_used).toUpperCase()) : '';
            appendMessage('bot', reply, providerBadge);
        } catch (err) {
            typingEl.remove();
            appendMessage('bot', '{{ __('messages.chatbot_error_reply') }}');
        } finally {
            sendBtn.disabled = false;
            if (window.matchMedia('(min-width: 768px)').matches) {
                input.focus();
            }
        }
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        sendPrompt(input.value);
    });

    if (chipsContainer) {
        chipsContainer.querySelectorAll('.sv-chatbot__chip').forEach(function (chip) {
            chip.addEventListener('click', function () {
                const promptText = chip.getAttribute('data-prompt');
                if (promptText) {
                    sendPrompt(promptText);
                }
            });
        });
    }
});
</script>

