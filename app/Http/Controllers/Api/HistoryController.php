<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function __construct(private readonly ChatService $chat) {}

    public function __invoke(Request $request): JsonResponse
    {
        $sessionId = (string) ($request->input('session_id') ?? md5($request->ip().$request->userAgent()));

        if (Conversation::where('session_id', $sessionId)->exists()) {
            Conversation::where('session_id', $sessionId)
                ->whereIn('status', ['active', 'human_requested'])
                ->whereNotNull('current_page')
                ->update(['current_page' => (string) $request->input('current_page')]);
        }

        return response()->json([
            'success' => true,
            'session_id' => $sessionId,
            'history' => $this->chat->history($sessionId),
            'suggested_questions' => $this->chat->suggestedQuestions(),
        ]);
    }
}
