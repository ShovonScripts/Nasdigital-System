<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\HumanRequest;
use App\Models\Message;
use App\Models\Visitor;
use Illuminate\Support\Facades\RateLimiter;

class ChatService
{
    public const SUGGESTED_QUESTIONS = [
        'Who is Mr. Nas?',
        'Tell me about Nas Digital.',
        'What is NasHub?',
        'How can you help my business?',
        'Can you build my website?',
        'How do I contact Mr. Nas?',
        'Can I schedule a consultation?',
    ];

    public function __construct(
        private readonly GroqService $ai,
        private readonly TelegramService $telegram,
        private readonly VisitorProfileService $profile,
    ) {}

    /**
     * @return array{visitor: Visitor, conversation: Conversation}
     */
    public function init(string $sessionId, array $data = []): array
    {
        $visitor = Visitor::firstOrCreate(
            ['session_id' => $sessionId],
            $this->visitorAttributes($sessionId, $data)
        );

        $conversation = Conversation::where('session_id', $sessionId)
            ->whereIn('status', ['active', 'human_requested'])
            ->orderByDesc('id')
            ->first();

        if (! $conversation) {
            $conversation = Conversation::create($this->conversationAttributes($visitor, $data));

            $this->telegram->newChatNotification(
                $sessionId,
                $data['current_page'] ?? request()->headers->get('referer', 'https://nasdigital.uk'),
                $data['name'] ?? 'Anonymous'
            );

            $visitor->increment('total_conversations');
        } elseif (! empty($data['current_page'])) {
            $conversation->update(['current_page' => $data['current_page']]);
        }

        return ['visitor' => $visitor, 'conversation' => $conversation];
    }

    /**
     * @return array{success: bool, message?: string, conversation_id?: int, timestamp?: string, error?: string}
     */
    public function processMessage(string $sessionId, string $message, array $context = []): array
    {
        $message = mb_substr(trim($message), 0, 2000);
        if ($message === '') {
            return ['success' => false, 'error' => 'Message cannot be empty'];
        }

        if (! $this->checkRateLimit($sessionId)) {
            return ['success' => false, 'error' => 'Too many requests. Please wait a moment.'];
        }

        $conversation = Conversation::where('session_id', $sessionId)
            ->whereIn('status', ['active', 'human_requested'])
            ->orderByDesc('id')
            ->first();

        if (! $conversation) {
            ['conversation' => $conversation] = $this->init($sessionId, $context);
        }

        $visitor = $conversation->visitor;

        $this->saveMessage($conversation, $visitor, 'user', $message);

        $history = $conversation->messages()
            ->orderByDesc('id')
            ->limit(50)
            ->get(['role', 'message'])
            ->reverse()
            ->values()
            ->toArray();

        $aiResult = $this->ai->generateResponse($message, $history);

        $this->saveMessage($conversation, $visitor, 'assistant', $aiResult['response'], [
            'ai_model' => $aiResult['model'],
            'ai_latency_ms' => $aiResult['latency_ms'],
        ]);

        $conversation->increment('message_count', 2);
        $visitor->increment('total_messages', 2);

        $page = $context['current_page'] ?? request()->headers->get('referer', 'https://nasdigital.uk');

        $this->telegram->visitorMessage(
            $message,
            $page,
            $context['name'] ?? 'Anonymous',
            $sessionId
        );

        if ($aiResult['confidence'] === 'low') {
            $this->telegram->lowConfidence($message, $page, $sessionId);
        }

        return [
            'success' => true,
            'message' => $aiResult['response'],
            'conversation_id' => $conversation->id,
            'timestamp' => now()->format('Y-m-d H:i:s'),
        ];
    }

    public function requestHuman(string $sessionId, string $latestMessage, array $context = []): array
    {
        $conversation = Conversation::where('session_id', $sessionId)
            ->whereIn('status', ['active', 'human_requested'])
            ->orderByDesc('id')
            ->first();

        if (! $conversation) {
            ['conversation' => $conversation] = $this->init($sessionId, $context);
        }

        $request = HumanRequest::create([
            'visitor_id' => $conversation->visitor_id,
            'conversation_id' => $conversation->id,
            'session_id' => $sessionId,
            'latest_message' => $latestMessage,
            'current_page' => $context['current_page'] ?? null,
            'caller_name' => $context['caller_name'] ?? null,
            'contact_info' => $context['contact_info'] ?? null,
            'contact_platform' => $context['contact_platform'] ?? 'whatsapp',
        ]);

        $conversation->update([
            'status' => 'human_requested',
            'human_requested_at' => now(),
        ]);

        $this->telegram->humanRequest(
            $context['current_page'] ?? request()->headers->get('referer', 'https://nasdigital.uk'),
            $latestMessage,
            $sessionId,
            $context['caller_name'] ?? $context['name'] ?? 'Anonymous',
            $context['contact_info'] ?? null,
            $context['contact_platform'] ?? 'whatsapp'
        );

        return [
            'success' => true,
            'message' => 'Our team has received your request. Mr. Nas or a team member will contact you soon.',
            'request_id' => $request->id,
        ];
    }

    public function history(string $sessionId): array
    {
        $conversation = Conversation::where('session_id', $sessionId)
            ->orderByDesc('id')
            ->first();

        if (! $conversation) {
            return [];
        }

        return $conversation->messages()
            ->orderByDesc('id')
            ->limit(50)
            ->get(['role', 'message', 'created_at'])
            ->reverse()
            ->values()
            ->toArray();
    }

    public function suggestedQuestions(): array
    {
        return self::SUGGESTED_QUESTIONS;
    }

    private function saveMessage(Conversation $conversation, Visitor $visitor, string $role, string $message, array $extra = []): void
    {
        Message::create([
            'conversation_id' => $conversation->id,
            'visitor_id' => $visitor->id,
            'session_id' => $conversation->session_id,
            'role' => $role,
            'message' => $message,
            'ai_model' => $extra['ai_model'] ?? null,
            'ai_latency_ms' => $extra['ai_latency_ms'] ?? null,
        ]);
    }

    private function checkRateLimit(string $identifier): bool
    {
        $key = 'chat:'.md5($identifier);

        if (RateLimiter::tooManyAttempts($key, 10)) {
            return false;
        }

        RateLimiter::hit($key, 60);

        return true;
    }

    private function visitorAttributes(string $sessionId, array $data): array
    {
        $profile = $this->profile->fromRequest($data);

        return [
            'session_id' => $sessionId,
            'name' => $data['name'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'ip_address' => $profile['ip'],
            'country' => $profile['country'],
            'city' => $profile['city'],
            'browser' => $profile['browser'],
            'device' => $profile['device'],
            'os' => $profile['os'],
            'language' => substr(request()->header('Accept-Language') ?? '', 0, 50),
            'screen_resolution' => $data['screen_resolution'] ?? null,
            'referrer' => request()->headers->get('referer') ?? null,
            'user_agent' => request()->userAgent(),
        ];
    }

    private function conversationAttributes(Visitor $visitor, array $data): array
    {
        $profile = $this->profile->fromRequest($data);

        return [
            'visitor_id' => $visitor->id,
            'session_id' => $visitor->session_id,
            'current_page' => $data['current_page'] ?? null,
            'page_title' => $data['page_title'] ?? 'Nas Digital',
            'ip_address' => $profile['ip'],
            'country' => $profile['country'],
            'city' => $profile['city'],
            'device' => $profile['device'],
            'browser' => $profile['browser'],
        ];
    }
}
