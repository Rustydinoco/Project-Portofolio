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

        $parsed = parse_url(trim($value));

        if (! is_array($parsed)) {
            $fail('Format URL tidak valid.');

            return;
        }

        $scheme = strtolower((string) ($parsed['scheme'] ?? ''));
        $host = strtolower((string) ($parsed['host'] ?? ''));

        if (! in_array($scheme, ['http', 'https'], true) || $host === '') {
            $fail('URL harus menggunakan protokol http atau https.');

            return;
        }

        $appHost = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));

        if ($host === 'localhost' || str_ends_with($host, '.localhost') || str_ends_with($host, '.local') || ($appHost !== '' && $host === $appHost)) {
            $fail('URL tujuan tidak boleh mengarah ke localhost atau domain aplikasi ini.');

            return;
        }

        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            if (! $this->isPublicIp($host)) {
                $fail('URL tujuan tidak boleh mengarah ke alamat IP privat atau internal.');
            }

            return;
        }

        if (! str_contains($host, '.')) {
            $fail('Domain URL tidak valid.');
        }
    }

    private function isPublicIp(string $ip): bool
    {
        return filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE,
        ) !== false;
    }
}
