<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\NewContactSubmissionMail;
use App\Models\ContactSubmission;
use App\Services\TelegramService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Models\SiteSetting;

class ContactController extends Controller
{
    public function __invoke(Request $request, TelegramService $telegram): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $submission = ContactSubmission::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'subject' => trim($validated['subject']),
            'message' => trim($validated['message']),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $this->notify($submission, $telegram);

        return response()->json([
            'success' => true,
            'message' => 'Contact form submitted successfully.',
            'id' => $submission->id,
        ]);
    }

    private function notify(ContactSubmission $submission, TelegramService $telegram): void
    {
        // Telegram alert (works even before SMTP is configured)
        try {
            $telegram->contactAlert(
                $submission->name,
                $submission->email,
                $submission->subject,
                $submission->message,
            );
        } catch (\Throwable $e) {
            report($e);
        }

        // Email notification to the configured inbox
        $notifyEmail = trim((string) SiteSetting::get('contact_notify_email', '')) ?: trim((string) config('mail.from.address'));
        if ($notifyEmail === '') {
            return;
        }

        try {
            Mail::to($notifyEmail)
                ->send(new NewContactSubmissionMail($submission));
        } catch (\Throwable $e) {
            Log::error('Contact notification email failed to send for submission #'.$submission->id, [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
