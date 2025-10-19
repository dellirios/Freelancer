<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Coquetel;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

/**
 * Seeder para criar o coquetel de teste ID 167
 */
class TestCoquetel167Seeder extends Seeder
{
    /**
     * Executa o seeder para criar o coquetel de teste
     */
    public function run(): void
    {
        DB::beginTransaction();
        
        try {
            // Criar ou encontrar categorias
            $categoriaDestilados = Category::firstOrCreate(['nome' => 'Destilados']);
            $categoriaSucos = Category::firstOrCreate(['nome' => 'Sucos']);
            $categoriaOutros = Category::firstOrCreate(['nome' => 'Outros']);
            
            // Criar ou encontrar ingredientes
            $cachaca = Item::firstOrCreate(
                ['nome' => 'Cachaça'],
                [
                    'categoria_id' => $categoriaDestilados->id,
                    'unidade_medida' => 'ml',
                    'custo_por_unidade' => 0.08
                ]
            );
            
            $cordial = Item::firstOrCreate(
                ['nome' => 'Cordial de Frutas vermelhas'],
                [
                    'categoria_id' => $categoriaSucos->id,
                    'unidade_medida' => 'ml',
                    'custo_por_unidade' => 0.15
                ]
            );
            
            $sucoTaiti = Item::firstOrCreate(
                ['nome' => 'Suco de taiti'],
                [
                    'categoria_id' => $categoriaSucos->id,
                    'unidade_medida' => 'ml',
                    'custo_por_unidade' => 0.05
                ]
            );
            
            $claraOvo = Item::firstOrCreate(
                ['nome' => 'Clara de ovo'],
                [
                    'categoria_id' => $categoriaOutros->id,
                    'unidade_medida' => 'ml',
                    'custo_por_unidade' => 0.10
                ]
            );
            
            // Remover coquetel existente se houver
            Coquetel::where('id', 167)->delete();
            
            // Criar o coquetel com ID específico
            $coquetel = new Coquetel();
            $coquetel->id = 167;
            $coquetel->nome = '15 Anos';
            $coquetel->descricao = 'Coquetel clássico com cachaça envelhecida e frutas vermelhas';
            $coquetel->instrucoes_preparo = 'Preparar em coqueteleira com gelo. Bater vigorosamente e coar.';
            $coquetel->created_at = '2025-09-12 20:43:00';
            $coquetel->updated_at = '2025-09-12 20:43:00';
            $coquetel->save();
            
            // Adicionar ingredientes ao coquetel
            $coquetel->itens()->attach([
                $cachaca->id => ['quantidade' => 50.00],
                $cordial->id => ['quantidade' => 40.00],
                $sucoTaiti->id => ['quantidade' => 25.00],
                $claraOvo->id => ['quantidade' => 20.00]
            ]);
            
            DB::commit();
            
            $this->command->info('Coquetel de teste ID 167 criado com sucesso!');
            $this->command->info('Nome: ' . $coquetel->nome);
            $this->command->info('Custo total estimado: R$ 13,25');
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Erro ao criar coquetel de teste: ' . $e->getMessage());
        }
    }
}