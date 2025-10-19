<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

/**
 * Controller para gerenciamento de conteúdo da Landing Page
 * 
 * Responsável por todas as operações relacionadas ao gerenciamento
 * de imagens, drinks e experiências da landing page principal.
 */
class LandingPageController extends Controller
{
    /**
     * Exibe a página de gerenciamento da landing page
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Carrega dados dos drinks e experiências
        $drinks = $this->getDrinksData();
        $experiencias = $this->getExperienciasData();
        
        // Inicializa arrays vazios para as imagens das galerias
        $imagensCardapio = [];
        $imagensConsultoria = [];
        $imagensEventos = [];
        
        return view('configuracoes.landing-page', compact(
            'drinks', 
            'experiencias',
            'imagensCardapio',
            'imagensConsultoria',
            'imagensEventos'
        ));
    }
    
    /**
     * Processa e otimiza uma imagem enviada
     *
     * @param \Illuminate\Http\UploadedFile $image
     * @param string $directory
     * @return string|null
     */
    private function processImage($image, $directory = 'landing-page')
    {
        if (!$image || !$image->isValid()) {
            return null;
        }
        
        // Validação de tipo de arquivo
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($image->getMimeType(), $allowedTypes)) {
            throw new \InvalidArgumentException('Tipo de arquivo não permitido. Use JPG, PNG ou WEBP.');
        }
        
        // Validação de tamanho (2MB máximo)
        if ($image->getSize() > 2048000) {
            throw new \InvalidArgumentException('Arquivo muito grande. Máximo permitido: 2MB.');
        }
        
        // Gerar nome único para o arquivo
        $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $path = "images/{$directory}";
        
        // Criar diretório se não existir
        $fullPath = storage_path("app/public/{$path}");
        if (!file_exists($fullPath)) {
            mkdir($fullPath, 0755, true);
        }
        
        // Salvar arquivo original
        $savedPath = $image->storeAs("public/{$path}", $filename);
        
        // Otimizar imagem se for JPG ou PNG
        $this->optimizeImage(storage_path("app/{$savedPath}"));
        
        return str_replace('public/', '', $savedPath);
    }
    
    /**
     * Otimiza uma imagem redimensionando e comprimindo
     *
     * @param string $imagePath
     * @return void
     */
    private function optimizeImage($imagePath)
    {
        if (!file_exists($imagePath)) {
            return;
        }
        
        $imageInfo = getimagesize($imagePath);
        if (!$imageInfo) {
            return;
        }
        
        $width = $imageInfo[0];
        $height = $imageInfo[1];
        $type = $imageInfo[2];
        
        // Definir dimensões máximas
        $maxWidth = 800;
        $maxHeight = 600;
        
        // Calcular novas dimensões mantendo proporção
        if ($width > $maxWidth || $height > $maxHeight) {
            $ratio = min($maxWidth / $width, $maxHeight / $height);
            $newWidth = intval($width * $ratio);
            $newHeight = intval($height * $ratio);
        } else {
            $newWidth = $width;
            $newHeight = $height;
        }
        
        // Criar imagem a partir do arquivo original
        switch ($type) {
            case IMAGETYPE_JPEG:
                $sourceImage = imagecreatefromjpeg($imagePath);
                break;
            case IMAGETYPE_PNG:
                $sourceImage = imagecreatefrompng($imagePath);
                break;
            case IMAGETYPE_WEBP:
                $sourceImage = imagecreatefromwebp($imagePath);
                break;
            default:
                return;
        }
        
        if (!$sourceImage) {
            return;
        }
        
        // Criar nova imagem redimensionada
        $newImage = imagecreatetruecolor($newWidth, $newHeight);
        
        // Preservar transparência para PNG
        if ($type == IMAGETYPE_PNG) {
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
            $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
            imagefilledrectangle($newImage, 0, 0, $newWidth, $newHeight, $transparent);
        }
        
        // Redimensionar imagem
        imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        
        // Salvar imagem otimizada
        switch ($type) {
            case IMAGETYPE_JPEG:
                imagejpeg($newImage, $imagePath, 85); // Qualidade 85%
                break;
            case IMAGETYPE_PNG:
                imagepng($newImage, $imagePath, 6); // Compressão nível 6
                break;
            case IMAGETYPE_WEBP:
                imagewebp($newImage, $imagePath, 85); // Qualidade 85%
                break;
        }
        
        // Liberar memória
        imagedestroy($sourceImage);
        imagedestroy($newImage);
    }

    /**
     * Atualiza informações de um drink específico
     * 
     * @param Request $request
     * @param int $drinkId
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateDrink(Request $request, $drinkId)
    {
        $validator = Validator::make($request->all(), [
            'nome' => 'required|string|max:255',
            'descricao' => 'required|string|max:500',
            'preco' => 'nullable|numeric|min:0',
            'imagem' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'destaque' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $drinks = $this->getDrinksData();
            
            if (!isset($drinks[$drinkId])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Drink não encontrado'
                ], 404);
            }

            // Atualiza dados do drink
            $drinks[$drinkId]['nome'] = $request->nome;
            $drinks[$drinkId]['descricao'] = $request->descricao;
            $drinks[$drinkId]['preco'] = $request->preco;
            $drinks[$drinkId]['destaque'] = $request->boolean('destaque');

            // Processa upload de imagem se fornecida
            if ($request->hasFile('imagem')) {
                $imagemPath = $this->processImage($request->file('imagem'), 'drinks');
                $drinks[$drinkId]['imagem'] = $imagemPath;
            }

            // Salva dados atualizados
            $this->saveDrinksData($drinks);

            return response()->json([
                'success' => true,
                'message' => 'Drink atualizado com sucesso!',
                'data' => $drinks[$drinkId]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor'
            ], 500);
        }
    }

    /**
     * Atualiza informações de uma experiência específica
     * 
     * @param Request $request
     * @param int $experienciaId
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateExperiencia(Request $request, $experienciaId)
    {
        $validator = Validator::make($request->all(), [
            'nome' => 'required|string|max:255',
            'descricao' => 'required|string|max:500',
            'preco' => 'required|numeric|min:0',
            'imagem' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $experiencias = $this->getExperienciasData();
            
            if (!isset($experiencias[$experienciaId])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Experiência não encontrada'
                ], 404);
            }

            // Atualiza dados da experiência
            $experiencias[$experienciaId]['nome'] = $request->nome;
            $experiencias[$experienciaId]['descricao'] = $request->descricao;
            $experiencias[$experienciaId]['preco'] = $request->preco;

            // Processa upload de imagem se fornecida
            if ($request->hasFile('imagem')) {
                $imagemPath = $this->processImage($request->file('imagem'), 'experiencias');
                $experiencias[$experienciaId]['imagem'] = $imagemPath;
            }

            // Salva dados atualizados
            $this->saveExperienciasData($experiencias);

            return response()->json([
                'success' => true,
                'message' => 'Experiência atualizada com sucesso!',
                'data' => $experiencias[$experienciaId]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor'
            ], 500);
        }
    }

    /**
     * Processa upload e otimização de imagem
     * 
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $categoria
     * @return string
     */
    private function processarImagemUpload($file, $categoria)
    {
        // Gera nome único para o arquivo
        $nomeArquivo = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $caminhoCompleto = "landing-page/{$categoria}/{$nomeArquivo}";

        // Redimensiona e otimiza a imagem
        $manager = new ImageManager(new Driver());
        $imagem = $manager->read($file);
        
        // Define dimensões baseadas na categoria
        if ($categoria === 'drinks') {
            $imagem->scale(width: 400, height: 300);
        } else if ($categoria === 'experiencias') {
            $imagem->scale(width: 500, height: 400);
        }

        // Salva no storage com compressão
        $imagemProcessada = $imagem->toJpeg(quality: 85);
        Storage::disk('public')->put($caminhoCompleto, $imagemProcessada);

        return $caminhoCompleto;
    }

    /**
     * Carrega dados dos drinks do arquivo JSON
     * 
     * @return array
     */
    private function getDrinksData()
    {
        $caminhoArquivo = storage_path('app/landing-page/drinks.json');
        
        if (!file_exists($caminhoArquivo)) {
            return $this->getDefaultDrinksData();
        }

        $conteudo = file_get_contents($caminhoArquivo);
        return json_decode($conteudo, true) ?: $this->getDefaultDrinksData();
    }

    /**
     * Salva dados dos drinks no arquivo JSON
     * 
     * @param array $drinks
     * @return void
     */
    private function saveDrinksData($drinks)
    {
        $caminhoArquivo = storage_path('app/landing-page/drinks.json');
        $diretorio = dirname($caminhoArquivo);

        if (!is_dir($diretorio)) {
            mkdir($diretorio, 0755, true);
        }

        file_put_contents($caminhoArquivo, json_encode($drinks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * Carrega dados das experiências do arquivo JSON
     * 
     * @return array
     */
    private function getExperienciasData()
    {
        $caminhoArquivo = storage_path('app/landing-page/experiencias.json');
        
        if (!file_exists($caminhoArquivo)) {
            return $this->getDefaultExperienciasData();
        }

        $conteudo = file_get_contents($caminhoArquivo);
        return json_decode($conteudo, true) ?: $this->getDefaultExperienciasData();
    }

    /**
     * Salva dados das experiências no arquivo JSON
     * 
     * @param array $experiencias
     * @return void
     */
    private function saveExperienciasData($experiencias)
    {
        $caminhoArquivo = storage_path('app/landing-page/experiencias.json');
        $diretorio = dirname($caminhoArquivo);

        if (!is_dir($diretorio)) {
            mkdir($diretorio, 0755, true);
        }

        file_put_contents($caminhoArquivo, json_encode($experiencias, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * Retorna dados padrão dos drinks
     * 
     * @return array
     */
    private function getDefaultDrinksData()
    {
        return [
            0 => [
                'nome' => 'Pablo Lavall',
                'descricao' => 'Drink exclusivo criado especialmente para Pablo Lavall, com ingredientes premium e apresentação única.',
                'preco' => 45.00,
                'imagem' => null,
                'destaque' => true
            ],
            1 => [
                'nome' => 'Gin Tônica Premium',
                'descricao' => 'Gin artesanal com tônica especial, botânicos selecionados e guarnição de frutas cítricas.',
                'preco' => 28.00,
                'imagem' => null,
                'destaque' => false
            ],
            2 => [
                'nome' => 'Negroni Clássico',
                'descricao' => 'A receita tradicional italiana com gin, Campari e vermouth rosso, servido com casca de laranja.',
                'preco' => 32.00,
                'imagem' => null,
                'destaque' => false
            ]
        ];
    }

    /**
     * Retorna dados padrão das experiências
     * 
     * @return array
     */
    private function getDefaultExperienciasData()
    {
        return [
            0 => [
                'nome' => 'Kit Degustação Premium',
                'descricao' => 'Seleção especial de 6 drinks em miniatura para degustação em casa.',
                'preco' => 120.00,
                'imagem' => null
            ],
            1 => [
                'nome' => 'Caixa Duo Romântica',
                'descricao' => 'Dois drinks especiais para momentos a dois, com taças e acessórios inclusos.',
                'preco' => 85.00,
                'imagem' => null
            ],
            2 => [
                'nome' => 'Experiência Individual',
                'descricao' => 'Kit completo para preparar drinks profissionais em casa, com receitas exclusivas.',
                'preco' => 65.00,
                'imagem' => null
            ]
        ];
    }
}