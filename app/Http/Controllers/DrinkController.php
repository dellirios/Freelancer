<?php

namespace App\Http\Controllers;

use App\Models\Drink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

/**
 * Controller para gerenciamento de drinks
 * 
 * Responsável por todas as operações CRUD dos drinks,
 * incluindo upload, redimensionamento e organização de imagens.
 */
class DrinkController extends Controller
{
    /**
     * Exibe listagem dos drinks
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $drinks = Drink::ativo()->ordenados()->get();
        
        return view('drinks.index', compact('drinks'));
    }

    /**
     * Exibe formulário para criar novo drink
     * 
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('drinks.create');
    }

    /**
     * Armazena novo drink no banco de dados
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'required|string',
            'preco' => 'required|numeric|min:0',
            'imagem' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'ordem' => 'nullable|integer|min:0'
        ]);

        $imagemPath = $this->processarImagem($request->file('imagem'));

        Drink::create([
            'nome' => $request->nome,
            'descricao' => $request->descricao,
            'preco' => $request->preco,
            'imagem_path' => $imagemPath,
            'ordem' => $request->ordem ?? 0,
            'destaque' => $request->has('destaque'),
            'ativo' => true
        ]);

        return redirect()->route('drinks.index')
            ->with('success', 'Drink adicionado com sucesso!');
    }

    /**
     * Exibe detalhes do drink
     * 
     * @param \App\Models\Drink $drink
     * @return \Illuminate\View\View
     */
    public function show(Drink $drink)
    {
        return view('drinks.show', compact('drink'));
    }

    /**
     * Exibe formulário para editar drink
     * 
     * @param \App\Models\Drink $drink
     * @return \Illuminate\View\View
     */
    public function edit(Drink $drink)
    {
        return view('drinks.edit', compact('drink'));
    }

    /**
     * Atualiza drink no banco de dados
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Drink $drink
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Drink $drink)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'required|string',
            'preco' => 'required|numeric|min:0',
            'imagem' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'ordem' => 'nullable|integer|min:0',
            'ativo' => 'boolean'
        ]);

        $dados = [
            'nome' => $request->nome,
            'descricao' => $request->descricao,
            'preco' => $request->preco,
            'ordem' => $request->ordem ?? 0,
            'destaque' => $request->has('destaque'),
            'ativo' => $request->has('ativo')
        ];

        // Se uma nova imagem foi enviada
        if ($request->hasFile('imagem')) {
            // Remove a imagem antiga
            if (file_exists(public_path($drink->imagem_path))) {
                unlink(public_path($drink->imagem_path));
            }
            
            $dados['imagem_path'] = $this->processarImagem($request->file('imagem'));
        }

        $drink->update($dados);

        return redirect()->route('drinks.index')
            ->with('success', 'Drink atualizado com sucesso!');
    }

    /**
     * Remove drink do banco de dados
     * 
     * @param \App\Models\Drink $drink
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Drink $drink)
    {
        // Remove a imagem do disco
        if (file_exists(public_path($drink->imagem_path))) {
            unlink(public_path($drink->imagem_path));
        }

        $drink->delete();

        return redirect()->route('drinks.index')
            ->with('success', 'Drink removido com sucesso!');
    }

    /**
     * Processa e redimensiona a imagem enviada
     * 
     * @param \Illuminate\Http\UploadedFile $imagem
     * @return string
     */
    private function processarImagem($imagem)
    {
        $nomeArquivo = Str::random(20) . '.' . $imagem->getClientOriginalExtension();
        $caminhoCompleto = "imagens/Galeria/drinks/{$nomeArquivo}";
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
     * Retorna todos os drinks via API
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function todosDrinks()
    {
        $drinks = Drink::ativo()
            ->ordenados()
            ->get();

        return response()->json([
            'success' => true,
            'drinks' => $drinks
        ]);
    }

    /**
     * Retorna drinks em destaque via API
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function emDestaque()
    {
        $drinks = Drink::ativo()
            ->emDestaque()
            ->ordenados()
            ->get();

        return response()->json($drinks);
    }
}
