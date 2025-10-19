<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

/**
 * Seeder para criar o usuário administrador do sistema.
 * 
 * Cria um usuário com permissões totais para gerenciar o sistema.
 */
class AdminUserSeeder extends Seeder
{
    /**
     * Executa o seeder para criar o usuário administrador.
     * 
     * @return void
     */
    public function run(): void
    {
        DB::transaction(function () {
            // Verificar se o usuário já existe
            $existingUser = User::where('email', 'admin@admin.com.br')->first();
            
            if ($existingUser) {
                $this->command->info('Usuário administrador já existe!');
                return;
            }
            
            // Criar o usuário administrador
            $admin = User::create([
                'name' => 'Danilo',
                'email' => 'admin@admin.com.br',
                'password' => Hash::make('12345678'),
                'email_verified_at' => now(),
            ]);
            
            $this->command->info('Usuário administrador criado com sucesso!');
            $this->command->info('Email: admin@admin.com.br');
            $this->command->info('Senha: 12345678');
        });
    }
}
