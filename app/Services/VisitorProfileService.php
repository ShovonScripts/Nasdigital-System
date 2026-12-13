<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class VisitorProfileService
{
    public function browser(string $ua): string
    {
        if (preg_match('/Edg\/([\d.]+)/i', $ua, $m)) {
            return 'Edge '.$m[1];
        }
        if (preg_match('/OPR\/([\d.]+)/i', $ua, $m)) {
            return 'Opera '.$m[1];
        }
        if (preg_match('/Firefox\/([\d.]+)/i', $ua, $m)) {
            return 'Firefox '.$m[1];
        }
        if (preg_match('/Chrome\/([\d.]+)/i', $ua, $m)) {
            return 'Chrome '.$m[1];
        }
        if (preg_match('/Safari\/([\d.]+)/i', $ua, $m)) {
            return 'Safari '.$m[1];
        }

        return 'Unknown';
    }

    public function device(string $ua): string
    {
        if (preg_match('/tablet|ipad|playbook|silk|android(?!.*mobile)/i', $ua)) {
            return 'Tablet';
        }
        if (preg_match('/mobile|iphone|ipod|blackberry|webos|opera mini|iemobile|wp desktop/i', $ua)) {
            return 'Mobile';
        }

        return 'Desktop';
    }

    public function os(string $ua): string
    {
        if (preg_match('/Windows NT ([\d.]+)/i', $ua, $m)) {
            $map = ['10.0' => '10', '6.3' => '8.1', '6.2' => '8', '6.1' => '7'];

            return 'Windows '.($map[$m[1]] ?? $m[1]);
        }
        if (preg_match('/Mac OS X ([\d_]+)/i', $ua, $m)) {
            return 'macOS '.str_replace('_', '.', $m[1]);
        }
        if (preg_match('/Android ([\d.]+)/i', $ua, $m)) {
            return 'Android '.$m[1];
        }
        if (preg_match('/(?:iPhone OS|iOS) ([\d_]+)/i', $ua, $m)) {
            return 'iOS '.str_replace('_', '.', $m[1]);
        }
        if (preg_match('/Linux/i', $ua)) {
            return 'Linux';
        }

        return 'Unknown';
    }

    /**
     * @return array{country: string, city: string}
     */
    public function geo(string $ip): array
    {
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            try {
                $response = Http::timeout(2)
                    ->get('http://ip-api.com/json/'.rawurlencode($ip).'?fields=city,country,query');

                $data = $response->json();
                if ($data && ($data['query'] ?? '') === $ip) {
                    return [
                        'country' => $data['country'] ?? 'Unknown',
                        'city' => $data['city'] ?? 'Unknown',
                    ];
                }
            } catch (\Throwable $e) {
                // Geo lookup is best-effort.
            }
        }

        return ['country' => 'Unknown', 'city' => 'Unknown'];
    }

    /**
     * @return array{ip: string, browser: string, device: string, os: string, country: string, city: string}
     */
    public function fromRequest(array $input = []): array
    {
        $ip = $this->ip();
        $ua = request()->userAgent() ?? '';

        $geo = $this->geo($ip);

        return [
            'ip' => $ip,
            'browser' => $input['browser'] ?? $this->browser($ua),
            'device' => $input['device'] ?? $this->device($ua),
            'os' => $input['os'] ?? $this->os($ua),
            'country' => $geo['country'],
            'city' => $geo['city'],
        ];
    }

    public function ip(): string
    {
        foreach (['HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'HTTP_CLIENT_IP', 'REMOTE_ADDR'] as $header) {
            if (! empty(request()->server($header))) {
                $ips = explode(',', request()->server($header));
                $ip = trim($ips[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }

        return '0.0.0.0';
    }
}
