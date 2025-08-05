<?php
/**
 * Configuração Principal - Legendary Motorsport
 * 
 * Este arquivo centraliza todas as configurações do sistema
 * e deve ser incluído no início de todos os arquivos PHP.
 */

// Incluir configuração de caminhos
require_once __DIR__ . '/paths.php';

// Incluir configuração de banco de dados
require_once __DIR__ . '/database.php';

// Configurações do sistema
define('SITE_NAME', 'Legendary Motorsport');
define('SITE_VERSION', '2.0');
define('SITE_DESCRIPTION', 'Sistema de Gerenciamento de Carros Esportivos');

// Configurações de sessão
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Mude para 1 em produção com HTTPS

// Configurações de timezone
date_default_timezone_set('America/Sao_Paulo');

// Configurações de erro (mude para 0 em produção)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Configurações de segurança
define('HASH_COST', 12); // Custo do bcrypt
define('SESSION_TIMEOUT', 3600); // 1 hora em segundos

// Configurações de upload
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif']);

// Configurações de logs
define('LOG_ENABLED', true);
define('LOG_FILE', ROOT_PATH . '/logs/system.log');

/**
 * Função para inicializar o sistema
 */
function initializeSystem() {
    // Iniciar sessão se não estiver ativa
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Verificar timeout da sessão
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
        session_unset();
        session_destroy();
        header("Location: " . BASE_URL . "/php/auth/login.php");
        exit;
    }
    
    // Atualizar última atividade
    $_SESSION['last_activity'] = time();
}

/**
 * Função para verificar se o usuário está logado
 */
function isLoggedIn() {
    return isset($_SESSION["id"]);
}

/**
 * Função para verificar se o usuário é administrador
 */
function isAdmin() {
    return isLoggedIn() && $_SESSION["tipo"] === "admin";
}

/**
 * Função para verificar se o usuário é cliente
 */
function isCliente() {
    return isLoggedIn() && $_SESSION["tipo"] === "cliente";
}

/**
 * Função para obter informações do usuário logado
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['id'],
        'nome' => $_SESSION['nome'],
        'email' => $_SESSION['email'],
        'tipo' => $_SESSION['tipo'],
        'cpf' => $_SESSION['cpf'] ?? null
    ];
}

/**
 * Função para registrar logs do sistema
 */
function logSystem($message, $level = 'INFO') {
    if (!LOG_ENABLED) {
        return;
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] [$level] $message" . PHP_EOL;
    
    // Criar diretório de logs se não existir
    $logDir = dirname(LOG_FILE);
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    file_put_contents(LOG_FILE, $logMessage, FILE_APPEND | LOCK_EX);
}

/**
 * Função para sanitizar dados de entrada
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Função para validar email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Função para gerar token CSRF
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Função para verificar token CSRF
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Função para registrar log de autenticação
 */
function logAuth($usuario, $acao, $status = 'sucesso', $detalhes = '') {
    global $conn;
    
    if (!$conn) {
        return false;
    }
    
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'desconhecido';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'desconhecido';
    $data_hora = date('Y-m-d H:i:s');
    
    $sql = "INSERT INTO logs_autenticacao (usuario, acao, status, ip, user_agent, data_hora, detalhes) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("sssssss", $usuario, $acao, $status, $ip, $user_agent, $data_hora, $detalhes);
        return $stmt->execute();
    }
    
    return false;
}

// Inicializar sistema
initializeSystem();

// Registrar inicialização
logSystem('Sistema inicializado', 'INFO');
?> 