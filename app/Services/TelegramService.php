<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    private string $botToken;

    private string $chatId;

    private string $apiUrl;

    public function __construct()
    {
        $this->botToken = config('services.telegram.bot_token', env('TELEGRAM_BOT_TOKEN'));
        $this->chatId = config('services.telegram.chat_id', env('TELEGRAM_CHAT_ID'));
        $this->apiUrl = 'https://api.telegram.org/bot'.$this->botToken.'/sendMessage';
    }

    public function newChatNotification(string $sessionId, string $pageUrl, string $visitorName = 'Anonymous'): bool
    {
        $message = "\xF0\x9F\x92\xAC New Chat Started\n\n";
        $message .= "Visitor:\n".$this->sanitize($visitorName)."\n\n";
        $message .= "Session:\n<code>".$this->sanitize($sessionId)."</code>\n\n";
        $message .= "Website:\n".$this->sanitize($pageUrl)."\n\n";
        $message .= "Time:\n".now()->format('Y-m-d H:i:s');

        return $this->send($message);
    }

    public function visitorMessage(string $messageText, string $pageUrl, string $visitorName = 'Anonymous', string $sessionId = ''): bool
    {
        $message = "\xF0\x9F\x92\xAC Visitor Message\n\n";
        $message .= "Visitor:\n".$this->sanitize($visitorName)."\n\n";
        $message .= "Message:\n".$this->sanitize($messageText)."\n\n";
        if ($sessionId) {
            $message .= "Session:\n<code>".$this->sanitize($sessionId)."</code>\n\n";
        }
        $message .= "Page:\n".$this->sanitize($pageUrl)."\n\n";
        $message .= "Time:\n".now()->format('h:i A');

        return $this->send($message);
    }

    public function humanRequest(string $pageUrl, string $latestMessage, string $sessionId = '', string $visitorName = 'Anonymous', ?string $contactInfo = null, string $contactPlatform = 'whatsapp'): bool
    {
        $message = "\xF0\x9F\x9A\xA8 Human Support Requested\n\n";
        $message .= "Visitor wants to talk with a human.\n\n";
        $message .= "Name:\n".$this->sanitize($visitorName)."\n\n";
        if ($contactInfo) {
            if ($contactPlatform === 'telegram') {
                $message .= "Telegram:\n@".$this->sanitize(ltrim($contactInfo, '@'))."\n\n";
            } else {
                $message .= "WhatsApp:\n".$this->sanitize($contactInfo)."\n\n";
            }
        }
        if ($sessionId) {
            $message .= "Session:\n<code>".$this->sanitize($sessionId)."</code>\n\n";
        }
        $message .= "Current Page:\n".$this->sanitize($pageUrl)."\n\n";
        $message .= "Latest Message:\n".$this->sanitize($latestMessage)."\n\n";
        $message .= "Time:\n".now()->format('Y-m-d H:i:s');

        return $this->send($message);
    }

    public function contactAlert(string $name, string $email, string $subject, string $message): bool
    {
        $text = "\xF0\x9F\x93\xA9 <b>New Contact Form Submission</b>\n\n";
        $text .= "<b>Name:</b> ".$this->sanitize($name)."\n";
        $text .= "<b>Email:</b> ".$this->sanitize($email)."\n";
        $text .= "<b>Subject:</b> ".$this->sanitize($subject)."\n\n";
        $text .= "<b>Message:</b>\n".$this->sanitize(mb_substr($message, 0, 500))."\n\n";
        $text .= "\u{23F1} ".now()->format('Y-m-d H:i:s');

        return $this->send($text);
    }

    public function lowConfidence(string $question, string $pageUrl, string $sessionId = ''): bool
    {
        $message = "\xE2\x9D\x93 AI Low Confidence\n\n";
        $message .= "The AI could not confidently answer this question:\n\n";
        $message .= "Question:\n".$this->sanitize($question)."\n\n";
        if ($sessionId) {
            $message .= "Session:\n<code>".$this->sanitize($sessionId)."</code>\n\n";
        }
        $message .= "Page:\n".$this->sanitize($pageUrl)."\n\n";
        $message .= "Time:\n".now()->format('Y-m-d H:i:s');

        return $this->send($message);
    }

    public function visitNotification(array $data): bool
    {
        $message = "\u{1F310} <b>New Website Visitor</b>\n\n";
        $message .= "\u{1F4C5} Date: ".now()->format('Y-m-d')."\n";
        $message .= "\u{1F552} Time: ".now()->format('H:i:s')."\n";
        $message .= "\u{1F30D} IP Address: ".$this->sanitize($data['ip'] ?? 'unknown')."\n";
        $message .= "\u{1F4C4} Visited URL: ".$this->sanitize($data['url'] ?? '')."\n";
        $message .= "\u{1F4CC} Page Title: Nas Digital\n";
        $message .= "\u{1F310} Referrer: ".$this->sanitize($data['referrer'] ?? '')."\n";
        $message .= "\u{1F4BB} Device: ".$this->sanitize($data['device'] ?? '')."\n";
        $message .= "\u{1F5A5} Browser: ".$this->sanitize($data['browser'] ?? '')."\n";
        $message .= "\u{2699} Operating System: ".$this->sanitize($data['os'] ?? '')."\n";
        $message .= "\u{1F30E} Country: ".$this->sanitize($data['country'] ?? '')."\n";
        $message .= "\u{1F3D9} City: ".$this->sanitize($data['city'] ?? '')."\n";
        $message .= "\u{1F5E3} Language: ".$this->sanitize(explode(',', $data['language'] ?? '')[0] ?? '')."\n";
        $message .= "\u{23F1} Server Time: ".now()->format('Y-m-d H:i:s');

        return $this->send($message);
    }

    private function sanitize(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    private function send(string $text): bool
    {
        try {
            $response = Http::timeout(10)
                ->connectTimeout(3)
                ->asForm()
                ->post($this->apiUrl, [
                    'chat_id' => $this->chatId,
                    'text' => $text,
                    'parse_mode' => 'HTML',
                ]);

            if ($response->status() !== 200) {
                Log::warning('Telegram send failed', [
                    'status' => $response->status(),
                    'body' => substr($response->body(), 0, 200),
                ]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('Telegram exception', ['message' => $e->getMessage()]);

            return false;
        }
    }
}
