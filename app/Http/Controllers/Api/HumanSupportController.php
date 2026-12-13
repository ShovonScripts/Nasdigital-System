<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HumanSupportController extends Controller
{
    public function __construct(private readonly ChatService $chat) {}

    public function __invoke(Request $request): JsonResponse
    {
        $request->validate([
            'caller_name' => ['required', 'string', 'max:255'],
            'contact_info' => ['required', 'string', 'max:255'],
            'contact_platform' => ['required', 'string', 'in:whatsapp,telegram'],
        ]);

        $sessionId = (string) ($request->input('session_id') ?? md5($request->ip().$request->userAgent()));

        $data = $this->chat->requestHuman(
            $sessionId,
            (string) ($request->input('latest_message') ?? ''),
            [
                'current_page' => (string) $request->input('current_page'),
                'name' => (string) $request->input('name', 'Anonymous'),
                'caller_name' => (string) $request->input('caller_name'),
                'contact_info' => (string) $request->input('contact_info'),
                'contact_platform' => (string) $request->input('contact_platform'),
            ]
        );

        return response()->json($data);
    }
}
