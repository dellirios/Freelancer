<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Item;
use App\Models\Coquetel;
use Illuminate\Support\Facades\DB;

/**
 * Seeder para popular o banco com dados de teste
 * Cria categorias, itens e coquetéis de exemplo
 */
class CoqueteiSeeder extends Seeder
{
    /**
     * Executa o seeding do banco de dados
     * 
     * @return void
     */
    public function run(): void
    {
        DB::transaction(function () {
            // Criar categorias
            $bebidas = Category::create([
                'nome' => 'Bebidas Alcoólicas'
            ]);

            $frutas = Category::create([
                'nome' => 'Frutas e Sucos'
            ]);

            $complementos = Category::create([
                'nome' => 'Complementos'
            ]);

            // Criar itens de bebidas
            $cachaca = Item::create([
                'categoria_id' => $bebidas->id,
                'nome' => 'Cachaça 51',
                'unidade_medida' => 'ml',
                'custo_por_unidade' => 0.08
            ]);

            $vodka = Item::create([
                'categoria_id' => $bebidas->id,
                'nome' => 'Vodka Smirnoff',
                'unidade_medida' => 'ml',
                'custo_por_unidade' => 0.12
            ]);

            // Criar itens de frutas
            $limao = Item::create([
                'categoria_id' => $frutas->id,
                'nome' => 'Limão Tahiti',
                'unidade_medida' => 'un',
                'custo_por_unidade' => 0.50
            ]);

            $maracuja = Item::create([
                'categoria_id' => $frutas->id,
                'nome' => 'Polpa de Maracujá',
                'unidade_medida' => 'ml',
                'custo_por_unidade' => 0.02
            ]);

            $cranberry = Item::create([
                'categoria_id' => $frutas->id,
                'nome' => 'Suco de Cranberry',
                'unidade_medida' => 'ml',
                'custo_por_unidade' => 0.05
            ]);

            // Criar complementos
            $acucar = Item::create([
                'categoria_id' => $complementos->id,
                'nome' => 'Açúcar Cristal',
                'unidade_medida' => 'g',
                'custo_por_unidade' => 0.01
            ]);

            $gelo = Item::create([
                'categoria_id' => $complementos->id,
                'nome' => 'Gelo',
                'unidade_medida' => 'g',
                'custo_por_unidade' => 0.002
            ]);

            // Criar coquetéis
            $caipirinha = Coquetel::create([
                'nome' => 'Caipirinha Tradicional',
                'descricao' => 'A caipirinha clássica brasileira com limão',
                'instrucoes_preparo' => '1. Corte o limão em pedaços\n2. Macere com açúcar\n3. Adicione cachaça e gelo\n4. Misture bem'
            ]);

            // Adicionar ingredientes à caipirinha
            $caipirinha->itens()->attach([
                $cachaca->id => ['quantidade' => 60],
                $limao->id => ['quantidade' => 0.5],
                $acucar->id => ['quantidade' => 20],
                $gelo->id => ['quantidade' => 150]
            ]);

            $caipivodka = Coquetel::create([
                'nome' => 'Caipivodka de Maracujá',
                'descricao' => 'Variação da caipirinha com vodka e maracujá',
                'instrucoes_preparo' => '1. Adicione a polpa de maracujá no copo\n2. Acrescente açúcar e macere\n3. Adicione vodka e gelo\n4. Misture delicadamente'
            ]);

            // Adicionar ingredientes à caipivodka
            $caipivodka->itens()->attach([
                $vodka->id => ['quantidade' => 50],
                $maracuja->id => ['quantidade' => 80],
                $acucar->id => ['quantidade' => 15],
                $gelo->id => ['quantidade' => 120]
            ]);

            $cosmopolitan = Coquetel::create([
                'nome' => 'Cosmopolitan',
                'descricao' => 'Coquetel sofisticado com vodka e cranberry',
                'instrucoes_preparo' => '1. Em uma coqueteleira com gelo, adicione vodka\n2. Acrescente suco de cranberry\n3. Agite vigorosamente\n4. Coe em taça de martini'
            ]);

            // Adicionar ingredientes ao cosmopolitan
            $cosmopolitan->itens()->attach([
                $vodka->id => ['quantidade' => 45],
                $cranberry->id => ['quantidade' => 90],
                $gelo->id => ['quantidade' => 100]
            ]);
        });

        $this->command->info('Dados de teste criados com sucesso!');
        $this->command->info('- 3 categorias criadas');
        $this->command->info('- 7 itens criados');
        $this->command->info('- 3 coquetéis criados');
    }
}
