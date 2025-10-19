<?php

namespace App\Http\Controllers;

use App\Models\Galeria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

/**
 * Controller para gerenciamento de galerias de imagens
 * 
 * Responsável por todas as operações CRUD das galerias,
 * incluindo upload, redimensionamento e organização de imagens.
 */
class GaleriaController extends Controller
{
    /**
     * Exibe listagem das galerias organizadas por categoria
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $galerias = Galeria::ativas()->ordenadas()->get()->groupBy('categoria');
        
        return view('configuracoes.galerias.index', compact('galerias'));
    }

    /**
     * Exibe formulário para criar nova galeria
     * 
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $categorias = ['Cardapio', 'Consultoria', 'Galeria'];
        
        return view('configuracoes.galerias.create', compact('categorias'));
    }

    /**
     * Armazena nova galeria no banco de dados
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'categoria' => 'required|in:Cardapio,Consultoria,Galeria',
            'imagem' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'ordem' => 'nullable|integer|min:0'
        ]);

        $imagemPath = $this->processarImagem($request->file('imagem'), $request->categoria);

        Galeria::create([
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'categoria' => $request->categoria,
            'imagem_path' => $imagemPath,
            'ordem' => $request->ordem ?? 0,
            'ativo' => true
        ]);

        return redirect()->route('galerias.index')
            ->with('success', 'Imagem adicionada à galeria com sucesso!');
    }

    /**
     * Exibe formulário para editar galeria
     * 
     * @param \App\Models\Galeria $galeria
     * @return \Illuminate\View\View
     */
    public function edit(Galeria $galeria)
    {
        $categorias = ['Cardapio', 'Consultoria', 'Galeria'];
        
        return view('configuracoes.galerias.edit', compact('galeria', 'categorias'));
    }

    /**
     * Atualiza galeria no banco de dados
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Galeria $galeria
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Galeria $galeria)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'categoria' => 'required|in:Cardapio,Consultoria,Galeria',
            'imagem' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'ordem' => 'nullable|integer|min:0',
            'ativo' => 'boolean'
        ]);

        $dados = [
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'categoria' => $request->categoria,
            'ordem' => $request->ordem ?? 0,
            'ativo' => $request->has('ativo')
        ];

        // Se uma nova imagem foi enviada
        if ($request->hasFile('imagem')) {
            // Remove a imagem antiga
            if (file_exists(public_path($galeria->imagem_path))) {
                unlink(public_path($galeria->imagem_path));
            }
            
            $dados['imagem_path'] = $this->processarImagem($request->file('imagem'), $request->categoria);
        }

        $galeria->update($dados);

        return redirect()->route('galerias.index')
            ->with('success', 'Galeria atualizada com sucesso!');
    }

    /**
     * Remove galeria do banco de dados
     * 
     * @param \App\Models\Galeria $galeria
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Galeria $galeria)
    {
        // Remove a imagem do disco
        if (file_exists(public_path($galeria->imagem_path))) {
            unlink(public_path($galeria->imagem_path));
        }

        $galeria->delete();

        return redirect()->route('galerias.index')
            ->with('success', 'Imagem removida da galeria com sucesso!');
    }

    /**
     * Processa e redimensiona a imagem enviada
     * 
     * @param \Illuminate\Http\UploadedFile $imagem
     * @param string $categoria
     * @return string
     */
    private function processarImagem($imagem, $categoria)
    {
        $nomeArquivo = Str::random(20) . '.' . $imagem->getClientOriginalExtension();
        $caminhoCompleto = "imagens/{$categoria}/{$nomeArquivo}";
        $caminhoPublico = public_path($caminhoCompleto);

        // Cria o diretório se não existir
        $diretorio = dirname($caminhoPublico);
        if (!file_exists($diretorio)) {
            mkdir($diretorio, 0755, true);
        }

        // Redimensiona e otimiza a imagem
        $manager = new ImageManager(new Driver());
        $imagemProcessada = $manager->read($imagem->getRealPath());
        
        // Redimensiona mantendo proporção (máximo 800x600)
        $imagemProcessada->scale(width: 800, height: 600);

        // Salva com qualidade otimizada
        $imagemProcessada->save($caminhoPublico, quality: 85);

        return $caminhoCompleto;
    }

    /**
     * Retorna todas as galerias via API
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function todasGalerias()
    {
        $galerias = Galeria::ativas()
            ->ordenadas()
            ->get();

        return response()->json($galerias);
    }

    /**
     * Retorna galerias por categoria via API
     * 
     * @param string $categoria
     * @return \Illuminate\Http\JsonResponse
     */
    public function porCategoria($categoria)
    {
        $galerias = Galeria::ativas()
            ->porCategoria($categoria)
            ->ordenadas()
            ->get();

        return response()->json($galerias);
    }
}
