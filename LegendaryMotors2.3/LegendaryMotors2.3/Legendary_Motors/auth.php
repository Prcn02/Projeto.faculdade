<?php
session_start();

/**
 * Verifica se o usuário está logado
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION["id"]);
}

/**
 * Verifica se o usuário tem um tipo específico
 * @param string $tipo - Tipo de usuário (admin, cliente)
 * @return bool
 */
function hasRole($tipo) {
    return isLoggedIn() && $_SESSION["tipo"] === $tipo;
}

/**
 * Verifica se o usuário é administrador
 * @return bool
 */
function isAdmin() {
    return hasRole('admin');
}

/**
 * Verifica se o usuário é cliente
 * @return bool
 */
function isCliente() {
    return hasRole('cliente');
}

/**
 * Redireciona para login se não estiver logado
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

/**
 * Redireciona para login se não tiver o tipo específico
 * @param string $tipo - Tipo de usuário requerido
 */
function requireRole($tipo) {
    requireLogin();
    if (!hasRole($tipo)) {
        header("Location: login.php");
        exit;
    }
}

/**
 * Redireciona para login se não for administrador
 */
function requireAdmin() {
    requireRole('admin');
}

/**
 * Redireciona para login se não for cliente
 */
function requireCliente() {
    requireRole('cliente');
}

/**
 * Obtém o nome do usuário logado
 * @return string|null
 */
function getCurrentUserName() {
    return $_SESSION["nome"] ?? null;
}

/**
 * Obtém o email do usuário logado
 * @return string|null
 */
function getCurrentUserEmail() {
    return $_SESSION["email"] ?? null;
}

/**
 * Obtém o ID do usuário logado
 * @return int|null
 */
function getCurrentUserId() {
    return $_SESSION["id"] ?? null;
}

/**
 * Obtém o tipo do usuário logado
 * @return string|null
 */
function getCurrentUserType() {
    return $_SESSION["tipo"] ?? null;
}

/**
 * Exibe uma mensagem de erro de acesso negado
 */
function showAccessDenied() {
    echo '<div class="alert alert-danger" role="alert">
            <h4 class="alert-heading">Acesso Negado!</h4>
            <p>Você não tem permissão para acessar esta página.</p>
            <hr>
            <p class="mb-0">Entre em contato com o administrador se acredita que isso é um erro.</p>
          </div>';
}

/**
 * Gera um menu de navegação baseado no tipo de usuário
 * @return string
 */
function generateNavigationMenu() {
    $menu = '<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
                <div class="container">
                    <a class="navbar-brand" href="#">
                        <i class="fas fa-car"></i> Legendary Motorsport';
    
    if (isAdmin()) {
        $menu .= ' - Admin';
    } elseif (isCliente()) {
        $menu .= ' - Cliente';
    }
    
    $menu .= '</a>
                    <div class="navbar-nav ms-auto">
                        <span class="navbar-text me-3">
                            <i class="fas fa-user"></i> ' . htmlspecialchars(getCurrentUserName()) . '
                        </span>
                        <a href="logout.php" class="btn btn-outline-light btn-sm">
                            <i class="fas fa-sign-out-alt"></i> Sair
                        </a>
                    </div>
                </div>
            </nav>';
    
    return $menu;
}

/**
 * Registra um log de autenticação
 * @param int $usuario_id - ID do usuário
 * @param string $nome_usuario - Nome do usuário
 * @param string $cpf_usuario - CPF do usuário
 * @param string $acao - Ação (login, logout, tentativa_falha)
 * @param string $status - Status (sucesso, falha)
 * @return bool
 */
function registrarLogAutenticacao($usuario_id, $nome_usuario, $cpf_usuario, $acao, $status = 'sucesso') {
    global $conn;
    
    if (!$conn) {
        include 'database.php';
    }
    
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? null;
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? null;
    
    $query = "INSERT INTO logs_autenticacao (usuario_id, nome_usuario, cpf_usuario, acao, ip_address, user_agent, status) 
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($query);
    if ($stmt) {
        $stmt->bind_param("issssss", $usuario_id, $nome_usuario, $cpf_usuario, $acao, $ip_address, $user_agent, $status);
        return $stmt->execute();
    }
    
    return false;
}
?> 