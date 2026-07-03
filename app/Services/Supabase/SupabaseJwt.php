<?php

namespace App\Services\Supabase;

use Illuminate\Support\Arr;
use InvalidArgumentException;
use RuntimeException;

class SupabaseJwt
{
    public function decodeAndVerify(string $jwt): array
    {
        $parts = explode('.', $jwt);

        if (count($parts) !== 3) {
            throw new InvalidArgumentException('Format JWT tidak valid.');
        }

        [$encodedHeader, $encodedPayload, $encodedSignature] = $parts;

        $header = $this->jsonDecode($this->base64UrlDecode($encodedHeader));
        $payload = $this->jsonDecode($this->base64UrlDecode($encodedPayload));

        if (($header['alg'] ?? null) !== 'HS256') {
            throw new RuntimeException('Algoritma JWT tidak didukung. Gunakan HS256 dari Supabase Auth.');
        }

        $secret = config('supabase.jwt_secret');

        if (! $secret) {
            throw new RuntimeException('SUPABASE_JWT_SECRET belum diisi di .env.');
        }

        $expectedSignature = hash_hmac('sha256', $encodedHeader.'.'.$encodedPayload, $secret, true);
        $actualSignature = $this->base64UrlDecode($encodedSignature);

        if (! hash_equals($expectedSignature, $actualSignature)) {
            throw new RuntimeException('Signature JWT tidak valid.');
        }

        $now = time();

        if (isset($payload['exp']) && $now >= (int) $payload['exp']) {
            throw new RuntimeException('JWT sudah kedaluwarsa.');
        }

        if (isset($payload['nbf']) && $now < (int) $payload['nbf']) {
            throw new RuntimeException('JWT belum aktif.');
        }

        $expectedAudience = config('supabase.jwt_audience');
        $audience = Arr::wrap($payload['aud'] ?? []);

        if ($expectedAudience && ! in_array($expectedAudience, $audience, true)) {
            throw new RuntimeException('Audience JWT tidak sesuai.');
        }

        $expectedIssuer = config('supabase.jwt_issuer');

        if ($expectedIssuer && ($payload['iss'] ?? null) !== $expectedIssuer) {
            throw new RuntimeException('Issuer JWT tidak sesuai.');
        }

        return $payload;
    }

    private function base64UrlDecode(string $value): string
    {
        $remainder = strlen($value) % 4;

        if ($remainder) {
            $value .= str_repeat('=', 4 - $remainder);
        }

        $decoded = base64_decode(strtr($value, '-_', '+/'), true);

        if ($decoded === false) {
            throw new InvalidArgumentException('Base64 JWT tidak valid.');
        }

        return $decoded;
    }

    private function jsonDecode(string $json): array
    {
        $decoded = json_decode($json, true);

        if (! is_array($decoded)) {
            throw new InvalidArgumentException('Payload JWT tidak valid.');
        }

        return $decoded;
    }
}
