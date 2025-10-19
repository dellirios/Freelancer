<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model para configurações do sistema
 * 
 * Responsável por:
 * - Armazenar configurações gerais do sistema
 * - Gerenciar logo e identidade visual
 * - Configurações de comportamento da aplicação
 */
class ConfiguracaoSistema extends Model
{
    use HasFactory;

    /**
     * Nome da tabela no banco de dados
     */
    protected $table = 'configuracoes_sistema';

    /**
     * Campos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'nome_sistema',
        'versao',
        'ambiente',
        'logo_path',
        'favicon_path',
        'cor_primaria',
        'cor_secundaria',
        'email_contato',
        'telefone_contato',
        'endereco',
        'configuracoes_json'
    ];

    /**
     * Campos que devem ser convertidos para tipos nativos
     */
    protected $casts = [
        'configuracoes_json' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Obtém as configurações do sistema ou retorna valores padrão
     * 
     * @return ConfiguracaoSistema|null
     */
    public static function obterConfiguracoes()
    {
        $config = self::first();
        
        if (!$config) {
            // Retorna configurações padrão se não existir registro
            $config = new self([
                'nome_sistema' => 'Sistema de Gestão',
                'versao' => '1.0.0',
                'ambiente' => 'desenvolvimento',
                'logo_path' => null,
                'favicon_path' => null,
                'cor_primaria' => '#3B82F6',
                'cor_secundaria' => '#64748B',
                'email_contato' => 'contato@sistema.com',
                'telefone_contato' => '(11) 99999-9999',
                'endereco' => 'Endereço não informado',
                'configuracoes_json' => []
            ]);
        }
        
        return $config;
    }

    /**
     * Obtém o caminho completo do logo
     * 
     * @return string|null
     */
    public function getLogoUrlAttribute()
    {
        return $this->logo_path ? asset($this->logo_path) : null;
    }

    /**
     * Obtém o caminho completo do favicon
     * 
     * @return string|null
     */
    public function getFaviconUrlAttribute()
    {
        return $this->favicon_path ? asset($this->favicon_path) : null;
    }
}