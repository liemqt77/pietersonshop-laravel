# Laravel Shop + Supabase + Auth Patch Terbaru

Patch ini menggabungkan:

- Auth login manual Laravel
- Role `super_admin`, `admin`, `staff`
- Dashboard dengan menu ikon seperti layout Android
- Modul shop awal: SO, Invoice, Product, Customer, Supplier, Payment, Stock, Reports
- Config Supabase PostgreSQL dan Supabase REST/JWT
- Middleware verifikasi Supabase JWT untuk API
- Command reset password admin agar hash Bcrypt Laravel benar

## Setelah ekstrak ke project

```bash
composer dump-autoload
php artisan optimize:clear
php artisan migrate
```

## Membuat / memperbaiki user super admin pieterson

```bash
php artisan admin:reset-password pieterson@pieterson.co.id --name=pieterson --role=super_admin
php artisan optimize:clear
```

Masukkan password baru saat diminta. Login menggunakan email dan password tersebut.

## Supabase PostgreSQL .env

Gunakan connection string dari Supabase Dashboard > Connect > Transaction pooler.

```env
DB_CONNECTION=pgsql
DB_HOST=aws-1-ap-south-1.pooler.supabase.com
DB_PORT=6543
DB_DATABASE=postgres
DB_USERNAME=postgres.project_ref_kamu
DB_PASSWORD="password_database_kamu"
```

Jika password mengandung simbol seperti `#`, `$`, `@`, `=`, atau spasi, bungkus dengan tanda kutip.
