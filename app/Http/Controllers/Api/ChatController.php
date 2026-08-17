<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function __construct(private readonly ChatService $chat)
    {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $sessionId = (string) ($request->input('session_id') ?? md5($request->ip() . $request->userAgent()));

        $data = $this->chat->processMessage(
            $sessionId,
            (string) $request->input('message'),
            [
                'current_page' => (string) $request->input('current_page'),
                'name' => (string) $request->input('name', 'Anonymous'),
                'screen_resolution' => (string) $request->input('screen_resolution'),
            ]
        );

        if (!$data['success']) {
            return response()->json(['success' => false, 'error' => $data['error']], 429);
        }

        return response()->json($data);
    }
}