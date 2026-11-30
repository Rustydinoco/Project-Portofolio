<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SafeExternalUrl implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('URL tidak valid.');

            return;
        }

        $url = trim($value);

        if ($url === '' || preg_match('/[\x00-\x20\x7F]/', $url) || filter_var($url, FILTER_VALIDATE_URL) === false) {
            $fail('Format URL tidak valid.');

            return;
        }

        $parsed = parse_url($url);

        if (! is_array($parsed)) {
            $fail('Format URL tidak valid.');

            return;
        }

        $scheme = strtolower((string) ($parsed['scheme'] ?? ''));
        $rawHost = strtolower((string) ($parsed['host'] ?? ''));
        $host = trim($rawHost, '[]');

        if (! in_array($scheme, ['http', 'https'], true) || $host === '') {
            $fail('URL harus menggunakan protokol http atau https.');

            return;
        }

        $appHost = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));
        $reqHost = strtolower((string) request()->getHost());

        if (
            $host === 'localhost'
            || str_ends_with($host, '.localhost')
            || str_ends_with($host, '.local')
            || ($appHost !== '' && $host === $appHost)
            || ($reqHost !== '' && $host === $reqHost)
        ) {
            $fail('URL tujuan tidak boleh mengarah ke localhost atau domain aplikasi ini.');

            return;
        }

        // Handle direct IPv4 / IPv6 literals (including bracketed IPv6 and IPv4-mapped IPv6)
        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            if (! $this->isPublicIp($host)) {
                $fail('URL tujuan tidak boleh mengarah ke alamat IP privat atau internal.');
            }

            return;
        }

        // Reject octal, hex, or shorthand numeric IPv4 forms (e.g., 0177.0.0.1, 0x7f.0.0.1, 127.1, 2130706433)
        if ($this->looksLikeNonStandardIp($host)) {
            $fail('URL tujuan tidak boleh menggunakan format IP non-standar.');

            return;
        }

        if (! str_contains($host, '.')) {
            $fail('Domain URL tidak valid.');
        }
    }

    private function isPublicIp(string $ip): bool
    {
        if (str_starts_with(strtolower($ip), '::ffff:')) {
            $mapped = substr($ip, 7);
            if (filter_var($mapped, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false) {
                return $this->isPublicIp($mapped);
            }
        }

        return filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE,
        ) !== false;
    }

    private function looksLikeNonStandardIp(string $host): bool
    {
        if (ip2long($host) !== false) {
            return true;
        }

        $parts = explode('.', $host);
        $allNumericLike = count($parts) >= 1 && count($parts) <= 4;

        foreach ($parts as $part) {
            if (! preg_match('/^(?:0x[0-9a-f]+|[0-9]+)$/i', $part)) {
                $allNumericLike = false;
                break;
            }
        }

        return $allNumericLike;
    }
}
