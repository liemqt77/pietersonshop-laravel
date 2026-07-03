<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Supabase Project
    |--------------------------------------------------------------------------
    |
    | SUPABASE_URL biasanya berbentuk:
    | https://xxxxxxxxxxxxxxxxxxxx.supabase.co
    |
    */
    'url' => env('SUPABASE_URL'),

    /*
    |--------------------------------------------------------------------------
    | Supabase API Keys
    |--------------------------------------------------------------------------
    |
    | anon_key boleh dipakai untuk request publik yang tetap mengikuti RLS.
    | service_role_key hanya untuk server Laravel. Jangan pernah kirim ke frontend.
    |
    */
    'anon_key' => env('SUPABASE_ANON_KEY'),
    'service_role_key' => env('SUPABASE_SERVICE_ROLE_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Supabase JWT
    |--------------------------------------------------------------------------
    |
    | jwt_secret digunakan Laravel untuk memvalidasi token Supabase Auth.
    | Ambil dari Supabase Dashboard > Project Settings > API > JWT Secret.
    |
    */
    'jwt_secret' => env('SUPABASE_JWT_SECRET'),
    'jwt_audience' => env('SUPABASE_JWT_AUDIENCE', 'authenticated'),
    'jwt_issuer' => env('SUPABASE_JWT_ISSUER'),

    /*
    |--------------------------------------------------------------------------
    | REST Endpoint
    |--------------------------------------------------------------------------
    */
    'rest_url' => env('SUPABASE_REST_URL', env('SUPABASE_URL') ? rtrim(env('SUPABASE_URL'), '/').'/rest/v1' : null),
];
