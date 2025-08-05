<?php
/**
 * Configuração de Caminhos - Legendary Motorsport
 * 
 * Este arquivo centraliza todos os caminhos do projeto para facilitar
 * a manutenção e evitar problemas de referência.
 */

// Definir constantes de caminho
define('ROOT_PATH', dirname(dirname(__DIR__)));
define('PHP_PATH', ROOT_PATH . '/php');
define('ASSETS_PATH', ROOT_PATH . '/assets');
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('SQL_PATH', ROOT_PATH . '/sql');
define('DOCS_PATH', ROOT_PATH . '/docs');

// Caminhos específicos
define('CSS_PATH', ASSETS_PATH . '/css');
define('JS_PATH', ASSETS_PATH . '/js');
define('IMAGES_PATH', ASSETS_PATH . '/images');

// Caminhos PHP por funcionalidade
define('ADMIN_PATH', PHP_PATH . '/admin');
define('AUTH_PATH', PHP_PATH . '/auth');
define('CONFIG_PATH', PHP_PATH . '/config');
define('PAGES_PATH', PHP_PATH . '/pages');

// URLs relativas (para uso em HTML)
// Detecta o caminho base automaticamente
$scriptName = $_SERVER['SCRIPT_NAME'];
$basePath = dirname(dirname($scriptName));
define('BASE_URL', $basePath === '/' ? '' : $basePath);

define('CSS_URL', BASE_URL . '/assets/css');
define('JS_URL', BASE_URL . '/assets/js');
define('IMAGES_URL', BASE_URL . '/assets/images');

/**
 * Função para incluir arquivos com caminho relativo
 */
function includeFile($path) {
    $fullPath = ROOT_PATH . '/' . $path;
    if (file_exists($fullPath)) {
        include $fullPath;
    } else {
        error_log("Arquivo não encontrado: " . $fullPath);
    }
}

/**
 * Função para obter URL de assets
 */
function assetUrl($path) {
    return BASE_URL . '/assets/' . $path;
}

/**
 * Função para obter URL de CSS
 */
function cssUrl($file) {
    return CSS_URL . '/' . $file;
}

/**
 * Função para obter URL de JavaScript
 */
function jsUrl($file) {
    return JS_URL . '/' . $file;
}

/**
 * Função para obter URL de imagens
 */
function imageUrl($file) {
    return IMAGES_URL . '/' . $file;
}

/**
 * Função para redirecionar para páginas
 */
function redirectTo($page) {
    $url = BASE_URL . '/php/' . $page;
    header("Location: $url");
    exit;
}

/**
 * Função para redirecionar para admin
 */
function redirectToAdmin($page) {
    $url = BASE_URL . '/php/admin/' . $page;
    header("Location: $url");
    exit;
}

/**
 * Função para redirecionar para auth
 */
function redirectToAuth($page) {
    $url = BASE_URL . '/php/auth/' . $page;
    header("Location: $url");
    exit;
}

/**
 * Função para redirecionar para pages
 */
function redirectToPages($page) {
    $url = BASE_URL . '/php/pages/' . $page;
    header("Location: $url");
    exit;
}

/**
 * Função para obter URL base dinamicamente
 */
function getBaseUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $scriptName = $_SERVER['SCRIPT_NAME'];
    $basePath = dirname(dirname($scriptName));
    
    return $protocol . '://' . $host . $basePath;
}
?> 