# Supabase untuk Laravel

Patch ini menambahkan konfigurasi Supabase untuk Laravel:

- `config/supabase.php`
- `app/Services/Supabase/SupabaseClient.php`
- `app/Services/Supabase/SupabaseJwt.php`
- `app/Http/Middleware/VerifySupabaseJwt.php`
- `app/Http/Controllers/Api/SupabaseTestController.php`
- `routes/api.php`
- tambahan variabel `.env.example`

## 1. Isi file `.env`

Ambil value dari Supabase Dashboard:

- `SUPABASE_URL`
- `SUPABASE_ANON_KEY`
- `SUPABASE_SERVICE_ROLE_KEY`
- `SUPABASE_JWT_SECRET`
- database host, port, username, password

Contoh:

```env
DB_CONNECTION=pgsql
DB_HOST=aws-0-ap-southeast-1.pooler.supabase.com
DB_PORT=6543
DB_DATABASE=postgres
DB_USERNAME=postgres.xxxxxxxxxxxxxxxxxxxx
DB_PASSWORD=password_database_supabase

SUPABASE_URL=https://xxxxxxxxxxxxxxxxxxxx.supabase.co
SUPABASE_REST_URL=${SUPABASE_URL}/rest/v1
SUPABASE_ANON_KEY=eyJ...
SUPABASE_SERVICE_ROLE_KEY=eyJ...
SUPABASE_JWT_SECRET=jwt_secret_dari_supabase
SUPABASE_JWT_AUDIENCE=authenticated
SUPABASE_JWT_ISSUER=${SUPABASE_URL}/auth/v1
```

> Penting: `SUPABASE_SERVICE_ROLE_KEY` dan `SUPABASE_JWT_SECRET` hanya boleh ada di server Laravel. Jangan masukkan ke frontend, Android, GitHub public, atau file JavaScript.

## 2. Aktifkan PostgreSQL driver PHP

Pastikan extension PostgreSQL aktif:

```bash
php -m | grep pgsql
```

Yang dibutuhkan biasanya:

```text
pdo_pgsql
pgsql
```

## 3. Jalankan migration Laravel ke Supabase PostgreSQL

```bash
php artisan config:clear
php artisan migrate
```

## 4. Test koneksi Supabase JWT

Endpoint test:

```text
GET /api/supabase/me
Authorization: Bearer TOKEN_DARI_SUPABASE_AUTH
```

Jika token valid, responsnya:

```json
{
  "message": "Token Supabase valid.",
  "user": {
    "id": "uuid-user-supabase",
    "email": "user@email.com",
    "role": "authenticated"
  }
}
```

## 5. Cara memakai SupabaseClient di Controller

```php
use App\Services\Supabase\SupabaseClient;

public function index(SupabaseClient $supabase)
{
    $response = $supabase->select('products', [
        'select' => '*',
        'order' => 'created_at.desc',
    ], useServiceRole: true);

    return $response->json();
}
```

Untuk data utama Laravel seperti users, products, invoices, dan sales orders, tetap lebih aman memakai Eloquent + PostgreSQL biasa. `SupabaseClient` ini disiapkan untuk kebutuhan akses REST Supabase atau integrasi tambahan.

## 6. Catatan untuk Laravel 11

Jika `routes/api.php` belum otomatis aktif di project kamu, buka `bootstrap/app.php` lalu pastikan ada konfigurasi routing API seperti ini:

```php
->withRouting(
    web: __DIR__.'/../routes/web.php',
    api: __DIR__.'/../routes/api.php',
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
)
```

## 7. Rekomendasi keamanan

- Jangan commit `.env` asli.
- Pakai `SUPABASE_SERVICE_ROLE_KEY` hanya untuk proses server-side.
- Untuk frontend/Android, gunakan `SUPABASE_ANON_KEY` saja.
- Aktifkan Row Level Security di Supabase jika tabel juga diakses langsung dari frontend.
- Untuk modul shop Laravel, gunakan migration Laravel agar struktur tabel tetap konsisten.
