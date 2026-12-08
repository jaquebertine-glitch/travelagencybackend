<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/** Crée le compte administrateur à partir de ADMIN_EMAIL / ADMIN_PASSWORD (.env). */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@lotusholidays.test')],
            [
                'name' => env('ADMIN_NAME', 'Administrateur'),
                'password' => env('ADMIN_PASSWORD', 'password'),
                'is_admin' => true,
            ],
        );
    }
}
