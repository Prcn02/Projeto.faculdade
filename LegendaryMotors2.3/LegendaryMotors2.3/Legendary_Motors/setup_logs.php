<?php
// Script para configurar a tabela de logs de autenticação
include 'database.php';

echo "<h2>Configurando Tabela de Logs de Autenticação</h2>";

// SQL para criar a tabela
$sql = "
-- Tabela para logs de autenticação
CREATE TABLE IF NOT EXISTS `logs_autenticacao` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `nome_usuario` varchar(50) NOT NULL,
  `cpf_usuario` varchar(50) NOT NULL,
  `acao` enum('login','logout','tentativa_falha') NOT NULL,
  `data_hora` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `status` enum('sucesso','falha') NOT NULL DEFAULT 'sucesso',
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  KEY `data_hora` (`data_hora`),
  KEY `nome_usuario` (`nome_usuario`),
  KEY `cpf_usuario` (`cpf_usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
";

if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>✓ Tabela 'logs_autenticacao' criada com sucesso!</p>";
} else {
    echo "<p style='color: red;'>✗ Erro ao criar tabela: " . $conn->error . "</p>";
}

// Inserir alguns logs de exemplo
$sample_logs = "
INSERT INTO `logs_autenticacao` (`usuario_id`, `nome_usuario`, `cpf_usuario`, `acao`, `data_hora`, `ip_address`, `user_agent`, `status`) VALUES
(1, 'Pedro Ribeiro Nunes', '16555379707', 'login', NOW() - INTERVAL 2 HOUR, '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', 'sucesso'),
(1, 'Pedro Ribeiro Nunes', '16555379707', 'logout', NOW() - INTERVAL 1 HOUR, '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', 'sucesso'),
(1, 'Pedro Ribeiro Nunes', '16555379707', 'login', NOW() - INTERVAL 30 MINUTE, '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', 'sucesso'),
(0, 'Usuário Desconhecido', 'N/A', 'tentativa_falha', NOW() - INTERVAL 15 MINUTE, '192.168.1.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', 'falha'),
(0, 'Usuário Desconhecido', 'N/A', 'tentativa_falha', NOW() - INTERVAL 10 MINUTE, '192.168.1.102', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', 'falha');
";

if ($conn->query($sample_logs) === TRUE) {
    echo "<p style='color: green;'>✓ Logs de exemplo inseridos com sucesso!</p>";
} else {
    echo "<p style='color: orange;'>⚠ Logs de exemplo já existem ou erro: " . $conn->error . "</p>";
}

// Verificar se a tabela foi criada
$result = $conn->query("SHOW TABLES LIKE 'logs_autenticacao'");
if ($result->num_rows > 0) {
    echo "<p style='color: green;'>✓ Tabela 'logs_autenticacao' existe no banco de dados.</p>";
    
    // Contar registros
    $count_result = $conn->query("SELECT COUNT(*) as total FROM logs_autenticacao");
    $count = $count_result->fetch_assoc()['total'];
    echo "<p>📊 Total de logs registrados: <strong>$count</strong></p>";
} else {
    echo "<p style='color: red;'>✗ Tabela 'logs_autenticacao' não foi criada.</p>";
}

echo "<hr>";
echo "<p><a href='admin.php'>← Voltar ao Painel Administrativo</a></p>";
echo "<p><a href='admin_logs.php'>📋 Ver Logs de Autenticação</a></p>";

$conn->close();
?> 