<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Services\AI\AiManager;
use App\Services\AI\ContextRetrieverService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Throwable;

class ChatbotController extends Controller
{
    public function __construct(
        protected ContextRetrieverService $contextRetriever,
        protected AiManager $aiManager,
    ) {}

    public function handleChat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        $prompt = trim($validated['message']);
        $context = $this->contextRetriever->retrieveContext($prompt);
        $activeProvider = $this->aiManager->getProviderName();

        try {
            $result = $this->aiManager->dispatch($prompt, $context);
            $reply = $result['reply'];
            $providerUsed = $result['provider_used'];
        } catch (Throwable $e) {
            Log::warning('Chatbot provider fallback triggered', [
                'provider' => $activeProvider,
                'error' => $e->getMessage(),
            ]);

            $reply = $this->contextRetriever->synthesizeLocalReply($prompt);
            $providerUsed = $activeProvider;
        }

        if (Auth::check() && Schema::hasTable('chat_messages')) {
            $userId = (int) Auth::id();

            ChatMessage::query()->create([
                'user_id' => $userId,
                'role' => 'user',
                'message' => $prompt,
            ]);

            ChatMessage::query()->create([
                'user_id' => $userId,
                'role' => 'bot',
                'message' => $reply,
                'provider_used' => $providerUsed,
            ]);

            $keepIds = ChatMessage::query()
                ->where('user_id', $userId)
                ->latest('id')
                ->limit(60)
                ->pluck('id');

            if ($keepIds->count() === 60) {
                ChatMessage::query()
                    ->where('user_id', $userId)
                    ->whereNotIn('id', $keepIds)
                    ->delete();
            }
        }

        return response()->json([
            'reply' => $reply,
            'provider_used' => $providerUsed,
        ]);
    }

    public function clearHistory(): JsonResponse
    {
        if (Auth::check() && Schema::hasTable('chat_messages')) {
            ChatMessage::query()->where('user_id', Auth::id())->delete();
        }

        return response()->json([
            'status' => 'cleared',
        ]);
    }
}
