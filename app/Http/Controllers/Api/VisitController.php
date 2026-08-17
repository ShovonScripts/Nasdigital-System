<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use App\Services\TelegramService;
use App\Services\VisitorProfileService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class VisitController extends Controller
{
    public function __construct(
        private readonly TelegramService $telegram,
        private readonly VisitorProfileService $profile,
    ) {
    }

    public function __invoke(Request $request): Response
    {
        $profile = $this->profile->fromRequest($request->all());
        $sessionId = (string) ($request->input('session_id') ?? md5($profile['ip'] . $request->userAgent()));
        $resolution = (string) ($request->input('res') ?? '');

        $visitor = Visitor::firstOrCreate(['session_id' => $sessionId], [
            'session_id' => $sessionId,
            'ip_address' => $profile['ip'],
            'country' => $profile['country'],
            'city' => $profile['city'],
            'browser' => $profile['browser'],
            'device' => $profile['device'],
            'os' => $profile['os'],
            'language' => substr($request->header('Accept-Language') ?? '', 0, 50),
            'screen_resolution' => $resolution,
            'referrer' => $request->headers->get('referer'),
            'user_agent' => $request->userAgent(),
        ]);

        $visitor->touch();

        $cooldownKey = 'visit_notify_' . $sessionId;
        if (!cache()->has($cooldownKey)) {
            cache()->put($cooldownKey, true, now()->addSeconds(5));

            $this->telegram->visitNotification([
                'ip' => $profile['ip'],
                'url' => $request->header('referer') ?? url('/'),
                'referrer' => $request->headers->get('referer') ?? 'Direct',
                'device' => $profile['device'],
                'browser' => $profile['browser'],
                'os' => $profile['os'],
                'country' => $profile['country'],
                'city' => $profile['city'],
                'language' => $request->header('Accept-Language') ?? 'unknown',
            ]);
        }

        return response(base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7'), 200, [
            'Content-Type' => 'image/gif',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }
}