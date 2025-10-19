<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * FormRequest para validação de dados de coquetéis
 * 
 * Valida informações básicas do coquetel e seus ingredientes,
 * garantindo integridade dos dados e relacionamentos corretos
 */
class CoqueteiRequest extends FormRequest
{
    /**
     * Determina se o usuário está autorizado a fazer esta requisição
     * 
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Obtém as regras de validação aplicáveis à requisição
     * 
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $coqueteiId = $this->route('coquetel') ? $this->route('coquetel')->id : null;
        
        return [
            // Validações básicas do coquetel
            'nome' => [
                'required',
                'string',
                'min:3',
                'max:100',
                Rule::unique('coqueteis', 'nome')->ignore($coqueteiId)
            ],
            'descricao' => [
                'nullable',
                'string',
                'max:500'
            ],
            'instrucoes_preparo' => [
                'nullable',
                'string',
                'max:2000'
            ],
            
            // Validações dos ingredientes
            'itens' => [
                'required',
                'array',
                'min:1',
                'max:20'
            ],
            'itens.*.id' => [
                'required',
                'integer',
                'exists:itens,id'
            ],
            'itens.*.quantidade' => [
                'required',
                'numeric',
                'min:0.01',
                'max:9999.99'
            ]
        ];
    }

    /**
     * Obtém as mensagens de erro personalizadas
     * 
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            // Mensagens para o coquetel
            'nome.required' => 'O nome do coquetel é obrigatório.',
            'nome.min' => 'O nome deve ter pelo menos 3 caracteres.',
            'nome.max' => 'O nome não pode exceder 100 caracteres.',
            'nome.unique' => 'Já existe um coquetel com este nome.',
            'descricao.max' => 'A descrição não pode exceder 500 caracteres.',
            'instrucoes_preparo.max' => 'As instruções não podem exceder 2000 caracteres.',
            
            // Mensagens para os ingredientes
            'itens.required' => 'É necessário adicionar pelo menos um ingrediente.',
            'itens.min' => 'É necessário adicionar pelo menos um ingrediente.',
            'itens.max' => 'Não é possível adicionar mais de 20 ingredientes.',
            'itens.*.id.required' => 'Selecione um ingrediente válido.',
            'itens.*.id.exists' => 'O ingrediente selecionado não existe.',
            'itens.*.quantidade.required' => 'A quantidade é obrigatória.',
            'itens.*.quantidade.min' => 'A quantidade deve ser maior que zero.',
            'itens.*.quantidade.max' => 'A quantidade não pode exceder 9999.99.',
            'itens.*.quantidade.numeric' => 'A quantidade deve ser um número válido.'
        ];
    }

    /**
     * Obtém os atributos personalizados para validação
     * 
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nome' => 'nome do coquetel',
            'descricao' => 'descrição',
            'instrucoes_preparo' => 'instruções de preparo',
            'itens' => 'ingredientes',
            'itens.*.id' => 'ingrediente',
            'itens.*.quantidade' => 'quantidade'
        ];
    }

    /**
     * Prepara os dados para validação
     * Remove ingredientes vazios e normaliza quantidades
     * 
     * @return void
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('itens')) {
            $itens = collect($this->itens)
                ->filter(function ($item) {
                    return !empty($item['id']) && !empty($item['quantidade']);
                })
                ->map(function ($item) {
                    $item['quantidade'] = str_replace(',', '.', $item['quantidade']);
                    return $item;
                })
                ->values()
                ->toArray();
            
            $this->merge(['itens' => $itens]);
        }
    }

    /**
     * Configura o validador após sua criação
     * Adiciona validações customizadas complexas
     * 
     * @param \Illuminate\Validation\Validator $validator
     * @return void
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Verifica se há ingredientes duplicados
            if ($this->has('itens')) {
                $ingredientIds = collect($this->itens)->pluck('id')->filter();
                $duplicates = $ingredientIds->duplicates();
                
                if ($duplicates->isNotEmpty()) {
                    $validator->errors()->add('itens', 'Não é possível adicionar o mesmo ingrediente mais de uma vez.');
                }
            }
        });
    }
}
