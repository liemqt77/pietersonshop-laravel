<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ResetAdminPassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Example:
     * php artisan admin:reset-password pieterson@pieterson.co.id --name=pieterson --role=super_admin
     */
    protected $signature = 'admin:reset-password
        {email : Email user admin/super admin}
        {--name= : Nama user jika user belum ada}
        {--role=super_admin : Role user, misalnya super_admin, admin, atau staff}
        {--password= : Password baru. Jika kosong, command akan meminta secara tersembunyi}';

    /**
     * The console command description.
     */
    protected $description = 'Membuat atau mereset password user admin/super admin dengan hash Bcrypt Laravel.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = strtolower(trim((string) $this->argument('email')));
        $name = trim((string) ($this->option('name') ?: explode('@', $email)[0]));
        $role = (string) $this->option('role');
        $password = (string) ($this->option('password') ?: $this->secret('Masukkan password baru'));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Email tidak valid.');
            return self::FAILURE;
        }

        if (! in_array($role, [User::ROLE_SUPER_ADMIN, User::ROLE_ADMIN, User::ROLE_STAFF], true)) {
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
    }
}
