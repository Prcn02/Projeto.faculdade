<?php
session_start();

// Registrar log de logout antes de destruir a sessão
if (isset($_SESSION["id"]) && isset($_SESSION["nome"]) && isset($_SESSION["cpf"])) {
    include("database.php");
    include("auth.php");
    
    registrarLogAutenticacao($_SESSION["id"], $_SESSION["nome"], $_SESSION["cpf"], 'logout', 'sucesso');
}

// Destruir todas as variáveis de sessão
$_SESSION = array();

// Se desejar destruir a sessão completamente, apague também o cookie de sessão
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finalmente, destruir a sessão
session_destroy();

// Redirecionar para a página de login
header("Location: login.php");
exit;
?>