# Fitur Auth, Role, Dashboard, dan Input Data Staff

Patch ini menambahkan fitur berikut:

1. Login manual Laravel menggunakan `Auth::attempt()`.
2. Role user: `super_admin`, `admin`, dan `staff`.
3. Admin dashboard untuk `super_admin` dan `admin`.
4. Form input data untuk staff.
5. Staff hanya bisa melihat data yang dia input sendiri.
6. Admin dan super admin bisa melihat semua data staff.

## File baru / berubah

- `routes/web.php`
- `app/Models/User.php`
- `app/Models/StaffData.php`
- `app/Http/Controllers/AuthController.php`
- `app/Http/Controllers/DashboardController.php`
- `app/Http/Controllers/StaffDataController.php`
- `database/migrations/2026_07_03_000001_add_role_to_users_table.php`
- `database/migrations/2026_07_03_000002_create_staff_data_table.php`
- `database/seeders/DatabaseSeeder.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/auth/login.blade.php`
- `resources/views/dashboard/index.blade.php`
- `resources/views/staff-data/create.blade.php`
- `resources/views/staff-data/index.blade.php`

## Cara menjalankan

Setelah file ditempel ke project Laravel utama, jalankan:

```bash
php artisan migrate
php artisan db:seed
php artisan serve
```

Akun demo:

```text
Super Admin:
email: superadmin@example.com
password: password123

Admin:
email: admin@example.com
password: password123

Staff:
email: staff@example.com
password: password123
```

## Catatan penting

File upload awal belum berisi full project Laravel karena tidak ada `composer.json`, `artisan`, dan `bootstrap/app.php`. Patch ini dibuat berdasarkan struktur Laravel modern yang terlihat dari file upload. Jika project utama kamu memiliki middleware/route khusus, patch ini masih bisa disesuaikan.
