CREATE DATABASE IF NOT EXISTS legendary_motors;
USE legendary_motors;


SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


CREATE TABLE usuarios (
  id int(11) NOT NULL,
  nome varchar(50) NOT NULL,
  data_nasci date NOT NULL,
  sexo varchar(20) NOT NULL,
  nome_materno varchar(50) NOT NULL,
  cpf varchar(50) NOT NULL,
  tel_cel varchar(50) NOT NULL,
  tel_fixo varchar(50) NOT NULL,
  cep varchar(50) NOT NULL,
  rua varchar(50) NOT NULL,
  casa_num varchar(10) NOT NULL,
  bairro varchar(40) NOT NULL,
  cidade varchar(40) NOT NULL,
  estado varchar(35) NOT NULL,
  email varchar(50) NOT NULL,
  senha varchar(255) NOT NULL,
  tipo enum('cliente','admin') NOT NULL DEFAULT 'cliente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- Criação da chave primária
ALTER TABLE usuarios
  ADD PRIMARY KEY (id);

-- Definição de auto incremento
ALTER TABLE usuarios
  MODIFY id int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

-- Inserção de usuários de exemplo

-- CLIENTES (5 usuários)
INSERT INTO usuarios (nome, data_nasci, sexo, nome_materno, cpf, tel_cel, tel_fixo, cep, rua, casa_num, bairro, cidade, estado, email, senha, tipo) VALUES
('João Silva Santos', '1985-03-15', 'Masculino', 'Maria Silva Santos', '123.456.789-01', '(11) 99999-1111', '(11) 3333-1111', '01234-567', 'Rua das Flores', '123', 'Centro', 'São Paulo', 'SP', 'Jsilva', '12345678', 'cliente'),
('Ana Paula Oliveira', '1990-07-22', 'Feminino', 'Claudia Oliveira Costa', '987.654.321-02', '(21) 98888-2222', '(21) 4444-2222', '20000-001', 'Avenida Rio Branco', '456', 'Centro', 'Rio de Janeiro', 'RJ', 'Anaoli', '12345678', 'cliente'),
('Carlos Eduardo Ferreira', '1982-11-08', 'Masculino', 'Lucia Ferreira Lima', '456.789.123-03', '(31) 97777-3333', '(31) 5555-3333', '30000-001', 'Rua da Liberdade', '789', 'Savassi', 'Belo Horizonte', 'MG', 'Caredu', '12345678', 'cliente'),
('Mariana Costa Lima', '1995-04-30', 'Feminino', 'Sandra Costa Lima', '789.123.456-04', '(41) 96666-4444', '(41) 6666-4444', '80000-001', 'Rua das Palmeiras', '321', 'Batel', 'Curitiba', 'PR', 'Marico', '12345678', 'cliente'),
('Roberto Almeida Souza', '1978-12-03', 'Masculino', 'Tereza Almeida Souza', '321.654.987-05', '(51) 95555-5555', '(51) 7777-5555', '90000-001', 'Avenida Borges de Medeiros', '654', 'Centro Histórico', 'Porto Alegre', 'RS', 'Robert', '12345678', 'cliente');

-- ADMINISTRADORES (3 usuários)
INSERT INTO usuarios (nome, data_nasci, sexo, nome_materno, cpf, tel_cel, tel_fixo, cep, rua, casa_num, bairro, cidade, estado, email, senha, tipo) VALUES
('Administrador Principal', '1980-01-10', 'Masculino', 'Maria Administradora Silva', '111.222.333-44', '(11) 91111-0000', '(11) 1111-0000', '01234-000', 'Rua Administrativa', '1', 'Centro', 'São Paulo', 'SP', 'Adminn', 'admin123', 'admin'),
('Gerente de Vendas', '1985-06-20', 'Feminino', 'Ana Gerente Costa', '222.333.444-55', '(11) 92222-0000', '(11) 2222-0000', '01234-001', 'Rua das Vendas', '2', 'Centro', 'São Paulo', 'SP', 'Gerent', 'gerente1', 'admin'),
('Supervisor Técnico', '1975-09-15', 'Masculino', 'Claudia Supervisor Lima', '333.444.555-66', '(11) 93333-0000', '(11) 3333-0000', '01234-002', 'Rua Técnica', '3', 'Centro', 'São Paulo', 'SP', 'Supert', 'supertec', 'admin');

COMMIT;