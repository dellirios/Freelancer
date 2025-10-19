<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Coquetel;
use Illuminate\Support\Facades\DB;

class TestCoqueteiSeeder extends Seeder
{
    /**
     * Executa o seeder para testar dados de coquetéis
     */
    public function run(): void
    {
        // Limpa a tabela primeiro
        DB::table('coquetel_item')->delete();
        DB::table('coqueteis')->delete();
        
        // Insere dados de teste
        $coqueteis = [
            [
                'nome' => 'Caipirinha Tradicional',
                'descricao' => 'A caipirinha clássica brasileira com limão',
                'instrucoes_preparo' => 'Macere o limão com açúcar, adicione cachaça e gelo.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nome' => 'Caipivodka de Maracujá',
                'descricao' => 'Variação da caipirinha com vodka e maracujá',
                'instrucoes_preparo' => 'Misture a polpa de maracujá com açúcar, adicione vodka e gelo.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nome' => 'Cosmopolitan',
                'descricao' => 'Coquetel sofisticado com vodka e cranberry',
                'instrucoes_preparo' => 'Misture vodka, suco de cranberry e gelo em uma coqueteleira.',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];
        
        foreach ($coqueteis as $coquetel) {
            Coquetel::create($coquetel);
        }
        
        // Exibe os dados inseridos
        $inserted = Coquetel::all(['id', 'nome']);
        echo "Coquetéis inseridos:\n";
        foreach ($inserted as $item) {
            echo "ID: {$item->id} - Nome: {$item->nome}\n";
        }
    }
}
