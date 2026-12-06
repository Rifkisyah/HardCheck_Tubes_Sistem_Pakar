<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\KnowledgeAuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'hardcheck:make-admin {email : Email untuk akun admin}';

    protected $description = 'Buat akun admin HardCheck secara lokal melalui prompt aman';

    public function handle(): int
    {
        $email = mb_strtolower(trim((string) $this->argument('email')));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Format email tidak valid.');

            return self::FAILURE;
        }

        if (User::query()->where('email', $email)->exists()) {
            $this->error('Email sudah digunakan. Command ini hanya membuat akun baru.');

            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Nama admin'));

        if ($name === '') {
            $this->error('Nama wajib diisi.');

            return self::FAILURE;
        }

        $password = $this->secret('Kata sandi admin (minimal 10 karakter)');
        $confirmation = $this->secret('Ulangi kata sandi');

        if (! is_string($password) || mb_strlen($password) < 10 || ! hash_equals($password, (string) $confirmation)) {
            $this->error('Kata sandi tidak valid atau tidak cocok.');

            return self::FAILURE;
        }

        $user = DB::transaction(function () use ($name, $email, $password): User {
            $user = new User([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
            ]);
            $user->role = 'admin';
            $user->save();

            KnowledgeAuditLog::query()->create([
                'actor_id' => null,
                'action' => 'user.admin_created',
                'entity_type' => 'user',
                'entity_id' => $user->id,
                'after_json' => [
                    'role' => 'admin',
                    'provisioning_method' => 'cli',
                ],
                'reason' => 'Akun admin dibuat melalui command provisioning CLI.',
            ]);

            return $user;
        });

        $this->info("Admin {$email} berhasil dibuat.");

        return self::SUCCESS;
    }
}
