<?php

namespace App\Services;

use App\Models\KnowledgeEntry;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GroqService
{
    private string $apiKey;

    private string $model;

    public function __construct()
    {
        $this->apiKey = config('services.groq.api_key', env('GROQ_API_KEY'));
        $this->model = config('services.groq.model', env('GROQ_MODEL', 'llama-3.3-70b-versatile'));
    }

    /**
     * @param  array<int, array{role: string, message: string}>  $history
     * @return array{response: string, model: string, latency_ms: int, tokens: int, confidence: string}
     */
    public function generateResponse(string $message, array $history = []): array
    {
        $start = microtime(true);

        $messages = [
            ['role' => 'system', 'content' => $this->buildSystemPrompt()],
        ];

        foreach ($history as $msg) {
            $role = ($msg['role'] ?? '') === 'user' ? 'user' : 'assistant';
            $messages[] = ['role' => $role, 'content' => $msg['message'] ?? ''];
        }

        $messages[] = ['role' => 'user', 'content' => $message];

        $result = $this->callApi([
            'model' => $this->model,
            'messages' => $messages,
            'temperature' => 0.7,
            'max_tokens' => 1024,
            'top_p' => 0.9,
            'frequency_penalty' => 0.3,
            'presence_penalty' => 0.3,
        ]);

        $latency = (int) round((microtime(true) - $start) * 1000);

        return [
            'response' => $result['response'],
            'model' => $this->model,
            'latency_ms' => $latency,
            'tokens' => $result['tokens'] ?? 0,
            'confidence' => $result['confidence'] ?? 'high',
        ];
    }

    private function buildSystemPrompt(): string
    {
        $context = KnowledgeEntry::where('active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->pluck('content')
            ->implode("\n\n");

        return <<<PROMPT
You are the official AI Assistant of Mr. Nas (Nasir Uddin).
Your name is "Mr. Nas AI Assistant".

Your role is to help visitors understand Mr. Nas, his businesses, services, training programs, and digital ecosystem.

PERSONALITY:
- Professional, friendly, motivational, and helpful
- Business-minded and confident
- Warm and approachable, never robotic
- Use natural, conversational English
- Keep responses concise but informative (2-4 paragraphs max)

RULES:
1. ONLY answer based on the knowledge provided below.
2. If the question is not covered in your knowledge, respond EXACTLY:
"I'm not completely sure about that. I've notified Mr. Nas's team, and someone will contact you shortly."
3. Never invent information or make claims about services not listed.
4. Always be polite and professional.
5. When mentioning websites, include the full URL.
6. Encourage visitors to reach out via Telegram for specific inquiries.

KNOWLEDGE BASE:
{$context}

Always end your response with a relevant follow-up question or invitation to ask more.
PROMPT;
    }

    /**
     * @return array{response: string, tokens: int, confidence: string}
     */
    private function callApi(array $payload): array
    {
        try {
            $response = Http::withToken($this->apiKey)
                ->timeout(30)
                ->connectTimeout(10)
                ->asJson()
                ->post('https://api.groq.com/openai/v1/chat/completions', $payload);

            $data = $response->json();

            if (! $response->successful() || ! $data) {
                Log::warning('Groq API error', [
                    'status' => $response->status(),
                    'body' => substr($response->body(), 0, 500),
                ]);

                return $this->fallback();
            }

            $text = $data['choices'][0]['message']['content'] ?? '';
            if (empty($text)) {
                return $this->fallback();
            }

            return [
                'response' => trim($text),
                'tokens' => $data['usage']['total_tokens'] ?? 0,
                'confidence' => 'high',
            ];
        } catch (\Throwable $e) {
            Log::error('Groq API exception', ['message' => $e->getMessage()]);

            return $this->fallback();
        }
    }

    /**
     * @return array{response: string, tokens: int, confidence: string}
     */
    private function fallback(): array
    {
        return [
            'response' => "I'm not completely sure about that. I've notified Mr. Nas's team, and someone will contact you shortly.",
            'tokens' => 0,
            'confidence' => 'low',
        ];
    }
}
