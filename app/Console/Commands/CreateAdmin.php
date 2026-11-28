<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateAdmin extends Command
{
    protected $signature = 'petcare:make-admin';

    protected $description = 'Buat akun admin PetCare secara interaktif';

    public function handle(): int
    {
        $name = trim((string) $this->ask('Nama admin'));
        $email = strtolower(trim((string) $this->ask('Email admin')));

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Nama dan alamat email yang valid wajib diisi.');

            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('Email tersebut sudah digunakan.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Kata sandi admin (minimal 12 karakter)');
        $confirmation = (string) $this->secret('Ulangi kata sandi admin');

        if (strlen($password) < 12 || ! hash_equals($password, $confirmation)) {
            $this->error('Kata sandi harus minimal 12 karakter dan kedua isian harus sama.');

            return self::FAILURE;
        }

        $admin = new User([
            'name' => $name,
            'email' => $email,
        ]);
        $admin->password = $password;
        $admin->role = 'admin';
        $admin->save();

        $this->info("Akun admin {$email} berhasil dibuat.");

        return self::SUCCESS;
    }
}