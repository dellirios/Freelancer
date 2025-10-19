<?php
/**
 * Arquivo index.php para hospedagem compartilhada
 * Este arquivo redireciona para a pasta public quando o domínio
 * não pode ser configurado para apontar diretamente para /public
 */

// Verificar se estamos na raiz e redirecionar para public
if (basename(__DIR__) !== 'public') {
    // Redirecionar para a pasta public
    $publicPath = '/public';
    
    // Construir a URL completa
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $requestUri = $_SERVER['REQUEST_URI'];
    
    // Se já estamos tentando acessar /public, evitar loop infinito
    if (strpos($requestUri, '/public') === 0) {
        // Incluir o index.php da pasta public
        require_once __DIR__ . '/public/index.php';
        exit;
    }
    
    // Redirecionar para /public
    $redirectUrl = $protocol . '://' . $host . $publicPath . $requestUri;
    header('Location: ' . $redirectUrl, true, 301);
    exit;
}

// Se estivermos na pasta public, incluir o index original
require_once __DIR__ . '/public/index.php';
?>