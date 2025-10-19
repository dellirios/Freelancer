<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            [
                'nome' => 'Bebidas',
                'descricao' => 'Bebidas alcoólicas e não alcoólicas para coquetéis'
            ],
            [
                'nome' => 'Frutas',
                'descricao' => 'Frutas frescas e congeladas para preparo de drinks'
            ],
            [
                'nome' => 'Especiarias',
                'descricao' => 'Temperos, especiarias e ervas aromáticas'
            ],
            [
                'nome' => 'Adoçantes',
                'descricao' => 'Açúcares, xaropes e outros adoçantes'
            ],
            [
                'nome' => 'Garnish',
                'descricao' => 'Ingredientes para decoração e finalização'
            ]
        ];

        foreach ($categorias as $categoria) {
            Category::firstOrCreate(
                ['nome' => $categoria['nome']],
                $categoria
            );
        }
    }
}
