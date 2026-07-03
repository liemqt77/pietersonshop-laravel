<?php

namespace App\Services\Supabase;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SupabaseClient
{
    public function __construct(
        private readonly ?string $url = null,
        private readonly ?string $anonKey = null,
        private readonly ?string $serviceRoleKey = null,
    ) {
    }

    public function rest(bool $useServiceRole = false): PendingRequest
    {
        $baseUrl = config('supabase.rest_url');
        $apiKey = $useServiceRole
            ? config('supabase.service_role_key')
            : config('supabase.anon_key');

        if (! $baseUrl || ! $apiKey) {
            throw new RuntimeException('Konfigurasi Supabase belum lengkap. Isi SUPABASE_URL dan Supabase API key di file .env.');
        }

        return Http::baseUrl($baseUrl)
            ->acceptJson()
            ->withHeaders([
                'apikey' => $apiKey,
                'Authorization' => 'Bearer '.$apiKey,
                'Content-Type' => 'application/json',
                'Prefer' => 'return=representation',
            ]);
    }

    public function table(string $table, bool $useServiceRole = false): PendingRequest
    {
        return $this->rest($useServiceRole)->withUrlParameters([
            'table' => $table,
        ]);
    }

    public function select(string $table, array $query = [], bool $useServiceRole = false)
    {
        return $this->rest($useServiceRole)->get('/'.$table, array_merge([
            'select' => '*',
        ], $query));
    }

    public function insert(string $table, array $payload, bool $useServiceRole = true)
    {
        return $this->rest($useServiceRole)->post('/'.$table, $payload);
    }

    public function update(string $table, array $payload, array $filters, bool $useServiceRole = true)
    {
        return $this->rest($useServiceRole)->patch('/'.$table, $filters + $payload);
    }
}
