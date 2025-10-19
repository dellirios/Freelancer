<?php
/**
 * Script de Verificação e Configuração de Permissões
 * Verifica e configura as permissões necessárias para o Laravel
 * funcionar corretamente em hospedagem compartilhada
 */

echo "=== VERIFICAÇÃO DE PERMISSÕES ===\n\n";

// Diretórios que precisam ser graváveis
$writableDirectories = [
    'storage' => [
        'description' => 'Diretório principal de armazenamento',
        'required' => true,
        'subdirs' => [
            'storage/app',
            'storage/app/public',
            'storage/framework',
            'storage/framework/cache',
            'storage/framework/cache/data',
            'storage/framework/sessions',
            'storage/framework/views',
            'storage/logs'
        ]
    ],
    'bootstrap/cache' => [
        'description' => 'Cache do Bootstrap',
        'required' => true,
        'subdirs' => []
    ],
    'public/storage' => [
        'description' => 'Link simbólico para storage público',
        'required' => false,
        'subdirs' => []
    ]
];

// Função para verificar permissões
function checkPermissions($path, $description, $required = true) {
    $fullPath = __DIR__ . '/' . $path;
    
    echo "Verificando: {$path} ({$description})\n";
    
    if (!file_exists($fullPath)) {
        echo "   ❌ NÃO EXISTE\n";
        if ($required) {
            echo "   🔧 Tentando criar...\n";
            if (mkdir($fullPath, 0755, true)) {
                echo "   ✅ CRIADO COM SUCESSO\n";
            } else {
                echo "   ❌ FALHA AO CRIAR\n";
                return false;
            }
        } else {
            echo "   ⚠️  OPCIONAL - NÃO CRIADO\n";
            return true;
        }
    }
    
    if (is_readable($fullPath)) {
        echo "   ✅ LEGÍVEL\n";
    } else {
        echo "   ❌ NÃO LEGÍVEL\n";
        return false;
    }
    
    if (is_writable($fullPath)) {
        echo "   ✅ GRAVÁVEL\n";
    } else {
        echo "   ❌ NÃO GRAVÁVEL\n";
        if ($required) {
            echo "   🔧 Tentando corrigir permissões...\n";
            if (chmod($fullPath, 0755)) {
                echo "   ✅ PERMISSÕES CORRIGIDAS\n";
            } else {
                echo "   ❌ FALHA AO CORRIGIR PERMISSÕES\n";
                return false;
            }
        }
    }
    
    // Mostrar permissões atuais
    $perms = fileperms($fullPath);
    $info = sprintf("%o", $perms & 0777);
    echo "   📋 PERMISSÕES ATUAIS: {$info}\n";
    
    echo "\n";
    return true;
}

// Verificar cada diretório
$allGood = true;

foreach ($writableDirectories as $dir => $config) {
    $result = checkPermissions($dir, $config['description'], $config['required']);
    if (!$result && $config['required']) {
        $allGood = false;
    }
    
    // Verificar subdiretórios
    foreach ($config['subdirs'] as $subdir) {
        $result = checkPermissions($subdir, "Subdiretório de {$dir}", true);
        if (!$result) {
            $allGood = false;
        }
    }
}

// Verificar arquivos específicos
echo "=== VERIFICAÇÃO DE ARQUIVOS ESPECÍFICOS ===\n\n";

$importantFiles = [
    '.env' => 'Arquivo de configuração do ambiente',
    'artisan' => 'Console do Laravel',
    'composer.json' => 'Dependências do Composer',
    'public/index.php' => 'Ponto de entrada da aplicação'
];

foreach ($importantFiles as $file => $description) {
    echo "Verificando: {$file} ({$description})\n";
    $fullPath = __DIR__ . '/' . $file;
    
    if (file_exists($fullPath)) {
        echo "   ✅ EXISTE\n";
        if (is_readable($fullPath)) {
            echo "   ✅ LEGÍVEL\n";
        } else {
            echo "   ❌ NÃO LEGÍVEL\n";
            $allGood = false;
        }
    } else {
        echo "   ❌ NÃO EXISTE\n";
        if ($file === '.env') {
            echo "   ⚠️  CRÍTICO: Copie .env.example para .env e configure\n";
            $allGood = false;
        }
    }
    echo "\n";
}

// Verificar link simbólico do storage
echo "=== VERIFICAÇÃO DO LINK SIMBÓLICO ===\n\n";
$storageLink = __DIR__ . '/public/storage';
if (is_link($storageLink)) {
    echo "✅ Link simbólico existe\n";
    $target = readlink($storageLink);
    echo "   🔗 Aponta para: {$target}\n";
    if (is_dir($target)) {
        echo "   ✅ Destino existe\n";
    } else {
        echo "   ❌ Destino não existe\n";
        $allGood = false;
    }
} elseif (is_dir($storageLink)) {
    echo "⚠️  Diretório existe (não é link simbólico)\n";
    echo "   💡 Considere usar: php artisan storage:link\n";
} else {
    echo "❌ Link simbólico não existe\n";
    echo "   🔧 Tentando criar...\n";
    $source = __DIR__ . '/storage/app/public';
    if (function_exists('symlink') && symlink($source, $storageLink)) {
        echo "   ✅ Link simbólico criado\n";
    } else {
        echo "   ❌ Falha ao criar link simbólico\n";
        echo "   💡 Execute manualmente: php artisan storage:link\n";
    }
}

echo "\n";

// Verificar configurações do servidor
echo "=== INFORMAÇÕES DO SERVIDOR ===\n\n";
echo "PHP Version: " . PHP_VERSION . "\n";
echo "Server Software: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'N/A') . "\n";
echo "Document Root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'N/A') . "\n";
echo "Current Directory: " . __DIR__ . "\n";
echo "User: " . (function_exists('posix_getpwuid') && function_exists('posix_geteuid') ? posix_getpwuid(posix_geteuid())['name'] : get_current_user()) . "\n";
echo "Umask: " . sprintf('%04o', umask()) . "\n";

// Verificar funções desabilitadas
$disabledFunctions = explode(',', ini_get('disable_functions'));
if (!empty($disabledFunctions[0])) {
    echo "\nFunções desabilitadas:\n";
    foreach ($disabledFunctions as $func) {
        echo "   - " . trim($func) . "\n";
    }
}

// Resultado final
echo "\n=== RESULTADO FINAL ===\n";
if ($allGood) {
    echo "✅ TODAS AS VERIFICAÇÕES PASSARAM!\n";
    echo "Sua aplicação está pronta para funcionar em hospedagem compartilhada.\n";
} else {
    echo "❌ ALGUMAS VERIFICAÇÕES FALHARAM!\n";
    echo "Corrija os problemas indicados acima antes de prosseguir.\n";
}

echo "\nPróximos passos recomendados:\n";
echo "1. Execute as migrations: php artisan migrate\n";
echo "2. Execute o script de otimização: php optimize-production.php\n";
echo "3. Teste a aplicação no navegador\n";
echo "4. Monitore os logs em storage/logs/\n";

// Salvar relatório
$report = [
    'timestamp' => date('Y-m-d H:i:s'),
    'status' => $allGood ? 'success' : 'failed',
    'php_version' => PHP_VERSION,
    'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'N/A',
    'document_root' => $_SERVER['DOCUMENT_ROOT'] ?? 'N/A',
    'current_directory' => __DIR__,
    'disabled_functions' => $disabledFunctions
];

file_put_contents(__DIR__ . '/permissions-report.json', json_encode($report, JSON_PRETTY_PRINT));
echo "\n📄 Relatório salvo em: permissions-report.json\n";
?>