<?php
/**
 * Configuração de Banco de Dados - Legendary Motorsport
 * 
 * Este arquivo gerencia a conexão com o banco de dados MySQL
 */

// Configurações do banco de dados
$host = "localhost";
$user = "root";
$pass = ""; // ou sua senha, se tiver
$db   = "legendary_motors"; // nome do banco de dados

// Criar conexão
$conn = new mysqli($host, $user, $pass, $db);

// Verificar conexão
if ($conn->connect_error) {
    error_log("Erro de conexão com banco de dados: " . $conn->connect_error);
    die("Erro de conexão com o banco de dados. Verifique os logs para mais detalhes.");
}

// Configurar charset para UTF-8
$conn->set_charset("utf8mb4");

// Configurar timezone do banco
$conn->query("SET time_zone = '-03:00'");

/**
 * Função para executar consultas com tratamento de erro
 */
function executeQuery($sql, $params = []) {
    global $conn;
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        error_log("Erro na preparação da query: " . $conn->error);
        return false;
    }
    
    if (!empty($params)) {
        $types = str_repeat('s', count($params)); // Assume todos como string
        $stmt->bind_param($types, ...$params);
    }
    
    $result = $stmt->execute();
    if (!$result) {
        error_log("Erro na execução da query: " . $stmt->error);
        return false;
    }
    
    return $stmt;
}

/**
 * Função para obter uma linha de resultado
 */
function getRow($sql, $params = []) {
    $stmt = executeQuery($sql, $params);
    if (!$stmt) {
        return false;
    }
    
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

/**
 * Função para obter múltiplas linhas de resultado
 */
function getRows($sql, $params = []) {
    $stmt = executeQuery($sql, $params);
    if (!$stmt) {
        return false;
    }
    
    $result = $stmt->get_result();
    $rows = [];
    
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    
    return $rows;
}
?>