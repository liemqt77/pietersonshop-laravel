<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SupabaseTestController extends Controller
{
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'message' => 'Token Supabase valid.',
            'user' => $request->attributes->get('supabase_user'),
        ]);
    }
}
