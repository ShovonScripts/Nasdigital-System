<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HumanSupportController extends Controller
{
    public function __construct(private readonly ChatService $chat)
    {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $request->validate([
            'caller_name' => ['required', 'string', 'max:255'],
            'telegram' => ['nullable', 'string', 'max:255'],
        ]);

        $sessionId = (string) ($request->input('session_id') ?? md5($request->ip() . $request->userAgent()));

        $data = $this->chat->requestHuman(
            $sessionId,
            (string) ($request->input('latest_message') ?? ''),
            [
                'current_page' => (string) $request->input('current_page'),
                'name' => (string) $request->input('name', 'Anonymous'),
                'caller_name' => (string) $request->input('caller_name'),
                'telegram' => (string) $request->input('telegram'),
            ]
        );

        return response()->json($data);
    }
}