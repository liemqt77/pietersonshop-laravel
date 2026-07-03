<?php

use App\Http\Controllers\Api\SupabaseTestController;
use App\Http\Middleware\VerifySupabaseJwt;
use Illuminate\Support\Facades\Route;

Route::get('/supabase/me', [SupabaseTestController::class, 'me'])
    ->middleware(VerifySupabaseJwt::class)
    ->name('api.supabase.me');
