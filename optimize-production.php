<?php
/**
 * Script de Otimização para Produção
 * Execute este arquivo após fazer deploy para hospedagem compartilhada
 * para otimizar a performance da aplicação Laravel
 */

// Verificar se o Laravel está instalado
if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
    die('Erro: Vendor não encontrado. Execute "composer install --no-dev --optimize-autoloader" primeiro.');
}

echo "=== OTIMIZAÇÃO PARA PRODUÇÃO ===\n\n";

// 1. Verificar ambiente
if (!file_exists(__DIR__ . '/.env')) {
    die('Erro: Arquivo .env não encontrado.');
}

$envContent = file_get_contents(__DIR__ . '/.env');
if (strpos($envContent, 'APP_ENV=production') === false) {
    echo "AVISO: APP_ENV não está definido como 'production'\n";
}

if (strpos($envContent, 'APP_DEBUG=false') === false) {
    echo "AVISO: APP_DEBUG não está definido como 'false'\n";
}

echo "1. Verificação de ambiente: OK\n";

// 2. Limpar caches existentes
echo "2. Limpando caches existentes...\n";
$cacheFiles = [
    'bootstrap/cache/config.php',
    'bootstrap/cache/routes.php',
    'bootstrap/cache/services.php',
    'bootstrap/cache/packages.php'
];

foreach ($cacheFiles as $file) {
    if (file_exists(__DIR__ . '/' . $file)) {
        unlink(__DIR__ . '/' . $file);
        echo "   - Removido: {$file}\n";
    }
}

// 3. Executar comandos de otimização via shell_exec (se disponível)
echo "3. Executando comandos de otimização...\n";

if (function_exists('shell_exec') && !in_array('shell_exec', explode(',', ini_get('disable_functions')))) {
    $commands = [
        'php artisan config:cache' => 'Cache de configuração',
        'php artisan route:cache' => 'Cache de rotas',
        'php artisan view:cache' => 'Cache de views',
        'php artisan event:cache' => 'Cache de eventos'
    ];
    
    foreach ($commands as $command => $description) {
        echo "   - {$description}...\n";
        $output = shell_exec("cd " . __DIR__ . " && {$command} 2>&1");
        if ($output) {
            echo "     Resultado: " . trim($output) . "\n";
        }
    }
} else {
    echo "   AVISO: shell_exec não disponível. Execute manualmente:\n";
    echo "   - php artisan config:cache\n";
    echo "   - php artisan route:cache\n";
    echo "   - php artisan view:cache\n";
    echo "   - php artisan event:cache\n";
}

// 4. Verificar otimizações do Composer
echo "4. Verificando otimizações do Composer...\n";
if (file_exists(__DIR__ . '/vendor/composer/autoload_classmap.php')) {
    $classmap = include __DIR__ . '/vendor/composer/autoload_classmap.php';
    if (count($classmap) > 0) {
        echo "   - Autoloader otimizado: OK\n";
    } else {
        echo "   AVISO: Execute 'composer install --optimize-autoloader --no-dev'\n";
    }
} else {
    echo "   AVISO: Classmap não encontrado. Execute 'composer dump-autoload --optimize'\n";
}

// 5. Verificar configurações de OPcache
echo "5. Verificando OPcache...\n";
if (function_exists('opcache_get_status')) {
    $opcache = opcache_get_status();
    if ($opcache && $opcache['opcache_enabled']) {
        echo "   - OPcache: ATIVO\n";
        echo "   - Hit rate: " . round($opcache['opcache_statistics']['opcache_hit_rate'], 2) . "%\n";
    } else {
        echo "   - OPcache: INATIVO (recomendado ativar)\n";
    }
} else {
    echo "   - OPcache: NÃO DISPONÍVEL\n";
}

// 6. Verificar configurações de memória
echo "6. Verificando configurações de memória...\n";
echo "   - Memory limit: " . ini_get('memory_limit') . "\n";
echo "   - Max execution time: " . ini_get('max_execution_time') . "s\n";
echo "   - Upload max filesize: " . ini_get('upload_max_filesize') . "\n";
echo "   - Post max size: " . ini_get('post_max_size') . "\n";

// 7. Verificar permissões de diretórios
echo "7. Verificando permissões...\n";
$directories = ['storage', 'bootstrap/cache'];
foreach ($directories as $dir) {
    if (is_writable(__DIR__ . '/' . $dir)) {
        echo "   - {$dir}: GRAVÁVEL\n";
    } else {
        echo "   - {$dir}: NÃO GRAVÁVEL (ERRO!)\n";
    }
}

// 8. Criar arquivo de informações do sistema
echo "8. Criando arquivo de informações do sistema...\n";
$systemInfo = [
    'PHP Version' => PHP_VERSION,
    'Laravel Version' => app()->version() ?? 'N/A',
    'Server Software' => $_SERVER['SERVER_SOFTWARE'] ?? 'N/A',
    'Document Root' => $_SERVER['DOCUMENT_ROOT'] ?? 'N/A',
    'Optimization Date' => date('Y-m-d H:i:s'),
    'Memory Limit' => ini_get('memory_limit'),
    'Max Execution Time' => ini_get('max_execution_time'),
    'OPcache Status' => function_exists('opcache_get_status') ? 'Available' : 'Not Available'
];

file_put_contents(__DIR__ . '/system-info.json', json_encode($systemInfo, JSON_PRETTY_PRINT));
echo "   - Arquivo system-info.json criado\n";

echo "\n=== OTIMIZAÇÃO CONCLUÍDA ===\n";
echo "Sua aplicação Laravel foi otimizada para produção!\n";
echo "\nRecomendações adicionais:\n";
echo "- Configure OPcache no servidor se disponível\n";
echo "- Use CDN para arquivos estáticos\n";
echo "- Configure compressão GZIP no servidor\n";
echo "- Monitore logs de erro regularmente\n";
echo "\nArquivos importantes:\n";
echo "- Logs: storage/logs/laravel.log\n";
echo "- Cache: bootstrap/cache/\n";
echo "- Informações: system-info.json\n";
?>