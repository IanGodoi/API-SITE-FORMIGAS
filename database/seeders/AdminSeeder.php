<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $usuario = config('admin.user');
        $senha = config('admin.password');

        if (User::where('user', $usuario)->exists()) {
            return;
        }

        if (empty($senha) || strlen($senha) < 12) {
            throw new RuntimeException(
                'Configure ADMIN_PASSWORD no .env com pelo menos 12 caracteres.'
            );
        }

        User::create([
            'name' => config('admin.name'),
            'user' => $usuario,
            'password' => Hash::make($senha),
        ]);
    }
}
