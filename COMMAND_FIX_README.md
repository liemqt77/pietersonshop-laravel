# Fix command admin:reset-password untuk Laravel 12

Patch ini memperbaiki error:

```text
Call to undefined method Illuminate\Foundation\Console\Kernel::starting()
```

Penyebabnya adalah command sebelumnya didaftarkan memakai `Artisan::starting()`, yang tidak cocok pada struktur Laravel 12 project ini.

## Cara pakai

1. Timpa file project dengan isi patch ini.
2. Jalankan:

```bash
composer dump-autoload
php artisan optimize:clear
php artisan list | findstr admin
```

3. Buat/reset user super admin:

```bash
php artisan admin:reset-password pieterson@pieterson.co.id --name=pieterson --role=super_admin
```

Atau langsung sertakan password tanpa prompt:

```bash
php artisan admin:reset-password pieterson@pieterson.co.id --name=pieterson --role=super_admin --password="PasswordBaru123!"
```

Password akan disimpan sebagai hash Bcrypt Laravel.
