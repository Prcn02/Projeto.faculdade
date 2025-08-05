CREATE TABLE `logs_autenticacao` (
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
  KEY `cpf_usuario` (`cpf_usuario`),
  CONSTRAINT `fk_logs_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

