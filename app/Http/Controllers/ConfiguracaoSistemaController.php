<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Galeria;
use App\Models\Drink;
use App\Models\ConfiguracaoSistema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

/**
 * Controller para gerenciar configurações do sistema
 * 
 * Responsável por:
 * - Gerenciar galeria de imagens
 * - Gerenciar logo do sistema
 * - Configurações gerais da aplicação
 */
class ConfiguracaoSistemaController extends Controller
{
    /**
     * Exibe a página de configurações do sistema
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $galerias = Galeria::ordenadas()->get();
        
        // Configurações padrão do sistema
        $configuracoes = [
            'estoque' => [
                'alerta_estoque_baixo' => 10,
                'alerta_estoque_critico' => 5,
                'dias_vencimento_alerta' => 30
            ],
            'funcionarios' => [
                'dias_alerta_treinamento' => 30,
                'dias_alerta_epi' => 15
            ],
            'eventos' => [
                'margem_seguranca_estoque' => 20,
                'dias_antecedencia_preparacao' => 7
            ],
            'sistema' => [
                'nome' => 'Sistema de Gestão',
                'versao' => '1.0.0',
                'ambiente' => 'desenvolvimento'
            ]
        ];
        
        return view('configuracoes.index', compact('galerias', 'configuracoes'));
    }

    /**
     * Atualiza o logo do sistema
     * Aceita apenas arquivos PNG e sempre salva como logo.png
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function atualizarLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:png|max:2048'
        ]);

        try {
            if ($request->hasFile('logo')) {
                $logo = $request->file('logo');
                
                // Define o caminho do logo
                $logoPath = public_path('logo.png');
                
                // Remove o logo anterior se existir
                if (File::exists($logoPath)) {
                    File::delete($logoPath);
                }

                // Move o arquivo diretamente para logo.png
                $logo->move(public_path(), 'logo.png');

                return redirect()->back()->with('success', 'Logo atualizado com sucesso!');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao atualizar logo: ' . $e->getMessage());
        }

        return redirect()->back()->with('error', 'Nenhum arquivo foi enviado.');
    }

    /**
     * Exibe a página de gerenciamento da landing page
     * 
     * @return \Illuminate\View\View
     */
    public function landingPage()
    {
        // Busca todas as imagens da galeria organizadas por categoria
        $galerias = Galeria::ativas()->ordenadas()->get()->groupBy('categoria');
        
        // Busca todos os drinks ativos
        $drinks = Drink::ativos()->ordenados()->get();
        
        // Dados de exemplo para experiências (podem ser movidos para um model específico)
        $experiencias = [
            [
                'id' => 1,
                'nome' => 'Experiência Premium',
                'descricao' => 'Uma experiência única com nossos melhores coquetéis',
                'preco' => 150.00,
                'destaque' => true
            ],
            [
                'id' => 2,
                'nome' => 'Degustação Especial',
                'descricao' => 'Deguste uma seleção especial de drinks autorais',
                'preco' => 120.00,
                'destaque' => false
            ]
        ];
        
        return view('configuracoes.landing-page', compact('galerias', 'drinks', 'experiencias'));
    }

    /**
     * Adiciona nova imagem à galeria
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function adicionarImagem(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'titulo' => 'nullable|string|max:255',
            'categoria' => 'required|in:cardapio,consultoria,eventos',
            'imagem' => 'required|image|mimes:jpeg,png,jpg|max:5120', // 5MB
        ]);

        try {
            if ($request->hasFile('imagem')) {
                $imagem = $request->file('imagem');
                $categoria = $request->categoria;
                
                // Define o diretório baseado na categoria
                $diretorio = "imagens/galeria/{$categoria}";
                $caminhoCompleto = public_path($diretorio);
                
                // Cria o diretório se não existir
                if (!File::exists($caminhoCompleto)) {
                    File::makeDirectory($caminhoCompleto, 0755, true);
                }

                // Gera nome único para o arquivo
                $nomeArquivo = time() . '_' . uniqid() . '.' . $imagem->getClientOriginalExtension();
                $caminhoImagem = "{$diretorio}/{$nomeArquivo}";
                $caminhoCompletoArquivo = public_path($caminhoImagem);

                // Processa a imagem
                $manager = new ImageManager(new Driver());
                $image = $manager->read($imagem);
                
                // Redimensiona para otimizar (máximo 1200x800)
                $image->scale(width: 1200, height: 800);

                // Otimiza qualidade
                $image->save($caminhoCompletoArquivo, quality: 85);

                // Salva no banco de dados
                Galeria::create([
                    'titulo' => $request->titulo,
                    'categoria' => $categoria,
                    'imagem_path' => '/' . $caminhoImagem,
                    'ordem' => 0,
                    'ativo' => true
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Imagem adicionada à galeria com sucesso!'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao adicionar imagem: ' . $e->getMessage()
            ], 500);
        }

        return response()->json([
            'success' => false,
            'message' => 'Nenhuma imagem foi enviada.'
        ], 400);
    }

    /**
     * Atualiza uma imagem da galeria
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function atualizarImagem(Request $request, $id): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'titulo' => 'nullable|string|max:255',
            'categoria' => 'required|in:cardapio,consultoria,eventos',
        ]);

        try {
            $galeria = Galeria::findOrFail($id);
            
            // Atualiza dados básicos
            $galeria->titulo = $request->titulo;
            $galeria->categoria = $request->categoria;
            $galeria->save();

            return response()->json([
                'success' => true,
                'message' => 'Imagem atualizada com sucesso!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar imagem: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove uma imagem da galeria
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function removerImagem($id): \Illuminate\Http\JsonResponse
    {
        try {
            $galeria = Galeria::findOrFail($id);
            
            // Remove o arquivo físico
            if ($galeria->imagem_path && File::exists(public_path($galeria->imagem_path))) {
                File::delete(public_path($galeria->imagem_path));
            }

            // Remove do banco de dados
            $galeria->delete();

            return response()->json([
                'success' => true,
                'message' => 'Imagem removida com sucesso!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao remover imagem: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Alterna o status ativo/inativo de uma imagem
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function alternarStatus($id): \Illuminate\Http\JsonResponse
    {
        try {
            $galeria = Galeria::findOrFail($id);
            $galeria->ativo = !$galeria->ativo;
            $galeria->save();

            $status = $galeria->ativo ? 'ativada' : 'desativada';
            return response()->json([
                'success' => true,
                'message' => "Imagem {$status} com sucesso!"
            ]);
        } catch (\Exception $e) {
            return response()->json([
            'success' => false,
            'message' => 'Erro ao alterar status: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Adiciona novo drink
 * 
 * @param Request $request
 * @return \Illuminate\Http\JsonResponse
 */
public function adicionarDrink(Request $request): \Illuminate\Http\JsonResponse
{
    $request->validate([
        'nome' => 'required|string|max:255',
        'descricao' => 'required|string',
        'preco' => 'required|numeric|min:0',
        'imagem' => 'required|image|mimes:jpeg,png,jpg|max:5120', // 5MB
    ]);

    try {
        if ($request->hasFile('imagem')) {
            $imagem = $request->file('imagem');
            
            // Define o diretório para drinks
            $diretorio = "imagens/Galeria/drinks";
            $caminhoCompleto = public_path($diretorio);
            
            // Cria o diretório se não existir
            if (!File::exists($caminhoCompleto)) {
                File::makeDirectory($caminhoCompleto, 0755, true);
            }

            // Gera nome único para o arquivo
            $nomeArquivo = time() . '_' . uniqid() . '.' . $imagem->getClientOriginalExtension();
            $caminhoImagem = "{$diretorio}/{$nomeArquivo}";
            $caminhoCompletoArquivo = public_path($caminhoImagem);

            // Processa a imagem
            $manager = new ImageManager(new Driver());
            $image = $manager->read($imagem);
            
            // Redimensiona para otimizar (máximo 800x600)
            $image->scale(width: 800, height: 600);

            // Otimiza qualidade
            $image->save($caminhoCompletoArquivo, quality: 85);

            // Salva no banco de dados
            Drink::create([
                'nome' => $request->nome,
                'descricao' => $request->descricao,
                'preco' => $request->preco,
                'imagem_path' => $caminhoImagem,
                'ordem' => 0,
                'destaque' => $request->has('destaque'),
                'ativo' => true
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Drink adicionado com sucesso!'
            ]);
        }
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erro ao adicionar drink: ' . $e->getMessage()
        ], 500);
    }

    return response()->json([
        'success' => false,
        'message' => 'Nenhuma imagem foi enviada.'
    ], 400);
}

/**
 * Atualiza um drink
 * 
 * @param Request $request
 * @param int $id
 * @return \Illuminate\Http\JsonResponse
 */
public function atualizarDrink(Request $request, $id): \Illuminate\Http\JsonResponse
{
    $request->validate([
        'nome' => 'required|string|max:255',
        'descricao' => 'required|string',
        'preco' => 'required|numeric|min:0',
        'imagem' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
    ]);

    try {
        $drink = Drink::findOrFail($id);
        
        // Atualiza dados básicos
        $drink->nome = $request->nome;
        $drink->descricao = $request->descricao;
        $drink->preco = $request->preco;
        $drink->destaque = $request->has('destaque');
        
        // Se uma nova imagem foi enviada
        if ($request->hasFile('imagem')) {
            // Remove a imagem antiga
            if ($drink->imagem_path && File::exists(public_path($drink->imagem_path))) {
                File::delete(public_path($drink->imagem_path));
            }
            
            $imagem = $request->file('imagem');
            $diretorio = "imagens/Galeria/drinks";
            $caminhoCompleto = public_path($diretorio);
            
            if (!File::exists($caminhoCompleto)) {
                File::makeDirectory($caminhoCompleto, 0755, true);
            }

            $nomeArquivo = time() . '_' . uniqid() . '.' . $imagem->getClientOriginalExtension();
            $caminhoImagem = "{$diretorio}/{$nomeArquivo}";
            $caminhoCompletoArquivo = public_path($caminhoImagem);

            $manager = new ImageManager(new Driver());
            $image = $manager->read($imagem);
            $image->scale(width: 800, height: 600);
            $image->save($caminhoCompletoArquivo, quality: 85);

            $drink->imagem_path = $caminhoImagem;
        }
        
        $drink->save();

        return response()->json([
            'success' => true,
            'message' => 'Drink atualizado com sucesso!'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erro ao atualizar drink: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Remove um drink
 * 
 * @param int $id
 * @return \Illuminate\Http\JsonResponse
 */
public function removerDrink($id): \Illuminate\Http\JsonResponse
{
    try {
        $drink = Drink::findOrFail($id);
        
        // Remove o arquivo físico
        if ($drink->imagem_path && File::exists(public_path($drink->imagem_path))) {
            File::delete(public_path($drink->imagem_path));
        }

        // Remove do banco de dados
        $drink->delete();

        return response()->json([
            'success' => true,
            'message' => 'Drink removido com sucesso!'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erro ao remover drink: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Alterna o status ativo/inativo de um drink
 * 
 * @param int $id
 * @return \Illuminate\Http\JsonResponse
 */
public function alternarStatusDrink($id): \Illuminate\Http\JsonResponse
{
    try {
        $drink = Drink::findOrFail($id);
        $drink->ativo = !$drink->ativo;
        $drink->save();

        $status = $drink->ativo ? 'ativado' : 'desativado';
        return response()->json([
            'success' => true,
            'message' => "Drink {$status} com sucesso!"
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erro ao alterar status: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Exibe a página welcome (landing page pública)
 * 
 * @return \Illuminate\View\View
 */
public function welcome()
{
    // Busca todos os drinks ativos ordenados
    $drinks = Drink::ativos()->ordenados()->get();
    
    return view('welcome', compact('drinks'));
}
}
