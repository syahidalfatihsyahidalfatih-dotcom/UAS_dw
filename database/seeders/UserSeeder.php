<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('SEED_PASSWORD');

        if (! is_string($password) || trim($password) === '') {
            $password = Str::password(32);
            $this->command?->warn('SEED_PASSWORD belum diatur di environment; password sementara acak dibuat untuk akun seeder.');
        }

        User::query()->updateOrCreate(
            ['email' => 'admin@umn-maritim.ac.id'],
            [
                'name' => 'Admin Portal UMN',
                'password' => Hash::make($password),
                'role' => 'admin',
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'editor@umn-maritim.ac.id'],
            [
                'name' => 'Humas & Publikasi UMN',
                'password' => Hash::make($password),
                'role' => 'editor',
            ],
        );
    }
}
