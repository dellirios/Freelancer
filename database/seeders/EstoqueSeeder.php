<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\Estoque;
use Illuminate\Support\Facades\DB;

/**
 * Seeder para popular a tabela de estoques
 * Cria registros de estoque inicial para todos os itens cadastrados
 */
class EstoqueSeeder extends Seeder
{
    /**
     * Executa o seeding da tabela estoques
     * 
     * @return void
     */
    public function run(): void
    {
        DB::transaction(function () {
            // Buscar todos os itens que não possuem estoque
            $itens = Item::whereDoesntHave('estoque')->get();
            
            if ($itens->isEmpty()) {
                $this->command->info('Todos os itens já possuem registros de estoque.');
                return;
            }
            
            $this->command->info("Criando registros de estoque para {$itens->count()} itens...");
            
            foreach ($itens as $item) {
                // Definir quantidade inicial baseada no tipo de item
                $quantidadeInicial = $this->getQuantidadeInicial($item);
                $estoqueMinimo = $this->getEstoqueMinimo($item);
                
                Estoque::create([
                    'item_id' => $item->id,
                    'quantidade' => $quantidadeInicial,
                    'estoque_minimo' => $estoqueMinimo
                ]);
                
                $this->command->line("✓ Estoque criado para: {$item->nome} (Qtd: {$quantidadeInicial}, Min: {$estoqueMinimo})");
            }
            
            $this->command->info('Registros de estoque criados com sucesso!');
        });
    }
    
    /**
     * Define a quantidade inicial baseada no tipo de item
     * 
     * @param Item $item
     * @return float
     */
    private function getQuantidadeInicial(Item $item): float
    {
        // Definir quantidades baseadas na unidade de medida
        switch ($item->unidade_medida) {
            case 'ml':
                return 1000.0; // 1 litro inicial para líquidos
            case 'g':
                return 500.0; // 500g inicial para sólidos
            case 'un':
            case 'unidade':
                return 10.0; // 10 unidades iniciais
            case 'kg':
                return 2.0; // 2kg inicial
            case 'l':
            case 'litro':
                return 5.0; // 5 litros inicial
            default:
                return 50.0; // Quantidade padrão
        }
    }
    
    /**
     * Define o estoque mínimo baseado no tipo de item
     * 
     * @param Item $item
     * @return float
     */
    private function getEstoqueMinimo(Item $item): float
    {
        // Definir estoque mínimo como 20% da quantidade inicial
        $quantidadeInicial = $this->getQuantidadeInicial($item);
        return round($quantidadeInicial * 0.2, 2);
    }
}