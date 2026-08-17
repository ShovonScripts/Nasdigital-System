<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function __construct(private readonly ChatService $chat)
    {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $sessionId = (string) ($request->input('session_id') ?? md5($request->ip() . $request->userAgent()));

        $this->chat->init($sessionId, [
            'current_page' => (string) $request->input('current_page'),
            'name' => (string) $request->input('name'),
            'screen_resolution' => (string) $request->input('screen_resolution'),
        ]);

        return response()->json([
            'success' => true,
            'session_id' => $sessionId,
            'history' => $this->chat->history($sessionId),
            'suggested_questions' => $this->chat->suggestedQuestions(),
        ]);
    }
}