<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:reset-password
    {email : Email user admin/super admin}
    {--name= : Nama user jika user belum ada}
    {--role=super_admin : Role user, misalnya super_admin, admin, atau staff}
    {--password= : Password baru. Jika kosong, command akan meminta secara tersembunyi}', function () {
    $email = strtolower(trim((string) $this->argument('email')));
    $name = trim((string) ($this->option('name') ?: explode('@', $email)[0]));
    $role = (string) $this->option('role');
    $password = (string) ($this->option('password') ?: $this->secret('Masukkan password baru'));

    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error('Email tidak valid.');
        return self::FAILURE;
    }

    $allowedRoles = ['super_admin', 'admin', 'staff'];

    if (! in_array($role, $allowedRoles, true)) {
        $this->error('Role tidak valid. Gunakan: super_admin, admin, atau staff.');
        return self::FAILURE;
    }

    if (strlen($password) < 8) {
        $this->error('Password minimal 8 karakter.');
        return self::FAILURE;
    }

    $user = User::updateOrCreate(
        ['email' => $email],
        [
            'name' => $name,
            'password' => Hash::make($password),
            'role' => $role,
            'email_verified_at' => now(),
        ]
    );

    $this->info('User berhasil dibuat/diupdate.');
    $this->line('Email : '.$user->email);
    $this->line('Name  : '.$user->name);
    $this->line('Role  : '.$user->role);
    $this->line('Hash  : '.$user->password);

    if (! str_starts_with($user->password, '$2y$')) {
        $this->warn('Perhatian: hash tidak diawali $2y$. Cek konfigurasi hashing Laravel kamu.');
    }

    return self::SUCCESS;
})->purpose('Membuat atau mereset password user admin/super admin dengan hash Bcrypt Laravel.');
