<?php
/**
 * Configuração global — detecta automaticamente a URL base
 * Funciona no XAMPP mesmo que o site esteja em qualquer subpasta (ex: htdocs/renascer/)
 */

// ─── Detecta URL base automaticamente ───────────────────────────────────────
function detectarBaseUrl() {
    $protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host      = $_SERVER['HTTP_HOST'];
    $script    = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);

    // Remove subdiretórios internos do site para chegar à raiz do projeto
    foreach (['/admin/', '/processar/', '/includes/'] as $sub) {
        $pos = strpos($script, $sub);
        if ($pos !== false) {
            $script = substr($script, 0, $pos) . '/placeholder.php';
            break;
        }
    }

    // Remove o nome do arquivo, mantendo apenas o caminho da pasta
    $pasta = rtrim(dirname($script), '/');

    return $protocolo . '://' . $host . $pasta . '/';
}

define('BASE_URL',    detectarBaseUrl());
define('ASSETS_URL',  BASE_URL . 'assets/');

// ─── Raiz do sistema de arquivos (para includes PHP) ─────────────────────────
define('SITE_ROOT', dirname(__DIR__) . DIRECTORY_SEPARATOR);
