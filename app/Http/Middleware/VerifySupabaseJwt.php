<?php

namespace App\Http\Middleware;

use App\Services\Supabase\SupabaseJwt;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class VerifySupabaseJwt
{
    public function __construct(private readonly SupabaseJwt $jwt)
    {
    }

    public function handle(Request $request, Closure $next): mixed
    {
        $token = $request->bearerToken();

        if (! $token) {
            return $this->unauthorized('Bearer token Supabase tidak ditemukan.');
        }

        try {
            $payload = $this->jwt->decodeAndVerify($token);
        } catch (Throwable $exception) {
            return $this->unauthorized($exception->getMessage());
        }

        $request->attributes->set('supabase_user', [
            'id' => $payload['sub'] ?? null,
            'email' => $payload['email'] ?? null,
            'role' => $payload['role'] ?? null,
            'payload' => $payload,
        ]);

        return $next($request);
    }

    private function unauthorized(string $message): JsonResponse
    {
        return response()->json([
            'message' => 'Unauthorized',
            'detail' => $message,
        ], 401);
    }
}
