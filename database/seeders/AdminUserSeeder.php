<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Verificar se já existe um admin
        if (User::where('email', 'admin@top5tiao.com')->exists()) {
            $this->command->info('Admin user already exists!');
            return;
        }

        // Criar usuário administrador
        User::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'name' => 'Administrador',
            'email' => 'admin@top5tiao.com',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
        ]);

        $this->command->info('Admin user created successfully!');
        $this->command->info('Email: admin@top5tiao.com');
        $this->command->info('Password: admin123');
    }
}