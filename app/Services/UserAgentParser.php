<?php

namespace App\Services;

class UserAgentParser
{
    /**
     * @return array{device_type: string, browser: string}
     */
    public function parse(?string $userAgent): array
    {
        $ua = (string) ($userAgent ?? '');

        $deviceType = 'Desktop';
        if (preg_match('/bot|crawler|spider|curl|wget/i', $ua)) {
            $deviceType = 'Bot';
        } elseif (preg_match('/ipad|tablet/i', $ua)) {
            $deviceType = 'Tablet';
        } elseif (preg_match('/mobile|iphone|android/i', $ua)) {
            $deviceType = 'Mobile';
        }

        $browser = 'Other';
        if (str_contains($ua, 'Edg/')) {
            $browser = 'Edge';
        } elseif (str_contains($ua, 'Firefox/')) {
            $browser = 'Firefox';
        } elseif (str_contains($ua, 'Chrome/') || str_contains($ua, 'CriOS/')) {
            $browser = 'Chrome';
        } elseif (str_contains($ua, 'Safari/')) {
            $browser = 'Safari';
        }

        return [
            'device_type' => $deviceType,
            'browser' => $browser,
        ];
    }
}
