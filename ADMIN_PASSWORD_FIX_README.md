# Perbaikan Password Admin / Super Admin Laravel

Error:

```text
This password does not use the Bcrypt algorithm.
```

berarti isi kolom `users.password` bukan hash Bcrypt Laravel yang valid. Jangan simpan password plain text, jangan menulis `\$2y\$`, dan jangan menambahkan teks `PASTE_HASH...` ke kolom password.

## Cara paling aman

Jalankan command berikut dari root project Laravel:

```bash
php artisan admin:reset-password pieterson@pieterson.co.id --name=pieterson --role=super_admin
```

Command akan meminta password baru secara tersembunyi. Masukkan password yang ingin kamu pakai untuk login.

Atau langsung lewat option:

```bash
php artisan admin:reset-password pieterson@pieterson.co.id --name=pieterson --role=super_admin --password="PasswordBaruKamu123!"
```

Setelah itu bersihkan cache:

```bash
php artisan optimize:clear
```

Login dengan:

```text
Email    : pieterson@pieterson.co.id
Password : password yang kamu masukkan ke command
Role     : super_admin
```

## Jika command belum terdeteksi

Pada sebagian struktur Laravel, command perlu didaftarkan manual. Buka `routes/console.php`, lalu tambahkan:

```php
Artisan::starting(function ($artisan) {
    $artisan->resolveCommands([
        \App\Console\Commands\ResetAdminPassword::class,
    ]);
});
```

Alternatif cepat via Tinker:

```bash
php artisan tinker
```

```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::updateOrCreate(
    ['email' => 'pieterson@pieterson.co.id'],
    [
        'name' => 'pieterson',
        'password' => Hash::make('PasswordBaruKamu123!'),
        'role' => 'super_admin',
        'email_verified_at' => now(),
    ]
);

$user->password;
```

Nilai password yang benar harus diawali:

```text
$2y$12$
```

Contoh yang salah:

```text
P\$2y\$12\$xxxPASTE_HASH_BCRYPT_DARI_TINKER_DI_SINI
password123
PASTE_HASH_PASSWORD_DI_SINI
```
