<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Seeder principal do sistema
 * 
 * Executa todos os seeders necessários para popular
 * o banco de dados com dados iniciais.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Criando usuário de teste
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        
        // Executando seeders do módulo de funcionários
        $this->call([
            CargoSeeder::class,
            EpiSeeder::class,
            UniformeSeeder::class,
        ]);
        
        $this->command->info('Todos os seeders executados com sucesso!');
    }
}
