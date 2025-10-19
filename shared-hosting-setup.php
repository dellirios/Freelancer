<?php
/**
 * Configuração para Hospedagem Compartilhada
 * Este arquivo deve ser executado uma única vez após o upload dos arquivos
 * para configurar a aplicação Laravel em hospedagem compartilhada
 */

// Verificar se o Laravel está instalado
if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
    die('Por favor, execute "composer install" primeiro.');
}

require_once __DIR__ . '/vendor/autoload.php';

// Configurações específicas para hospedagem compartilhada
echo "Configurando aplicação para hospedagem compartilhada...\n";

// 1. Verificar e criar diretórios necessários
$directories = [
    'storage/app',
    'storage/app/public',
    'storage/framework',
    'storage/framework/cache',
    'storage/framework/cache/data',
    'storage/framework/sessions',
    'storage/framework/views',
    'storage/logs',
    'bootstrap/cache'
];

foreach ($directories as $dir) {
    $fullPath = __DIR__ . '/' . $dir;
    if (!is_dir($fullPath)) {
        mkdir($fullPath, 0755, true);
        echo "Diretório criado: {$dir}\n";
    }
}

// 2. Configurar permissões (se possível)
echo "Configurando permissões...\n";
$writableDirectories = [
    'storage',
    'bootstrap/cache'
];

foreach ($writableDirectories as $dir) {
    $fullPath = __DIR__ . '/' . $dir;
    if (is_dir($fullPath)) {
        chmod($fullPath, 0755);
        echo "Permissões configuradas para: {$dir}\n";
    }
}

// 3. Criar link simbólico para storage (se não existir)
if (!file_exists(__DIR__ . '/public/storage')) {
    if (function_exists('symlink')) {
        symlink(__DIR__ . '/storage/app/public', __DIR__ . '/public/storage');
        echo "Link simbólico criado para storage\n";
    } else {
        echo "AVISO: Não foi possível criar link simbólico. Configure manualmente.\n";
    }
}

// 4. Limpar caches
echo "Limpando caches...\n";
if (file_exists(__DIR__ . '/bootstrap/cache/config.php')) {
    unlink(__DIR__ . '/bootstrap/cache/config.php');
}
if (file_exists(__DIR__ . '/bootstrap/cache/routes.php')) {
    unlink(__DIR__ . '/bootstrap/cache/routes.php');
}
if (file_exists(__DIR__ . '/bootstrap/cache/services.php')) {
    unlink(__DIR__ . '/bootstrap/cache/services.php');
}

// 5. Verificar arquivo .env
if (!file_exists(__DIR__ . '/.env')) {
    echo "ERRO: Arquivo .env não encontrado. Copie o .env.example e configure.\n";
} else {
    echo "Arquivo .env encontrado.\n";
}

// 6. Verificar chave da aplicação
$envContent = file_get_contents(__DIR__ . '/.env');
if (strpos($envContent, 'APP_KEY=base64:') === false || strpos($envContent, 'APP_KEY=') === false) {
    echo "AVISO: Chave da aplicação pode não estar configurada corretamente.\n";
    echo "Execute: php artisan key:generate\n";
}

echo "\n=== CONFIGURAÇÃO CONCLUÍDA ===\n";
echo "Próximos passos:\n";
echo "1. Execute as migrations: php artisan migrate\n";
echo "2. Execute os seeders (se necessário): php artisan db:seed\n";
echo "3. Otimize a aplicação: php artisan optimize\n";
echo "4. Configure o domínio para apontar para a pasta 'public'\n";
echo "\nSua aplicação Laravel está pronta para hospedagem compartilhada!\n";
?>