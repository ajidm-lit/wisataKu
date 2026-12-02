<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateAdmin extends Command
{
    protected $signature = 'wisataku:admin {email} {password} {name=Admin}';

    protected $description = 'Buat atau perbarui akun admin';

    public function handle(): int
    {
        User::updateOrCreate(
            ['email' => $this->argument('email')],
            [
                'name' => $this->argument('name'),
                'password' => $this->argument('password'),
                'role' => 'admin',
            ]
        );

        $this->info('Akun admin siap: ' . $this->argument('email'));

        return self::SUCCESS;
    }
}
