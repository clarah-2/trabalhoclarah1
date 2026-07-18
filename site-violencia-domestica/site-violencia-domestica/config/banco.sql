-- =====================================================
-- SCRIPT SQL - Site Violência Doméstica
-- Execute este script no phpMyAdmin ou MySQL CLI
-- =====================================================

CREATE DATABASE IF NOT EXISTS violencia_domestica
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE violencia_domestica;

-- Tabela de depoimentos
CREATE TABLE IF NOT EXISTS depoimentos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  idade INT NOT NULL,
  cidade VARCHAR(100) NOT NULL,
  estado CHAR(2) NOT NULL,
  depoimento TEXT NOT NULL,
  situacao ENUM('em_risco','saiu','recuperando','outro') NOT NULL,
  aceita_compartilhar TINYINT(1) DEFAULT 0,
  data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP,
  aprovado TINYINT(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela de contatos de ajuda (formulário de busca por ajuda)
CREATE TABLE IF NOT EXISTS pedidos_ajuda (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  idade INT NOT NULL,
  endereco TEXT NOT NULL,
  cidade VARCHAR(100) NOT NULL,
  estado CHAR(2) NOT NULL,
  telefone VARCHAR(20),
  email VARCHAR(200),
  tipo_violencia SET('fisica','psicologica','sexual','financeira','moral') NOT NULL,
  descricao TEXT,
  urgente TINYINT(1) DEFAULT 0,
  data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP,
  atendido TINYINT(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela de quiz (respostas)
CREATE TABLE IF NOT EXISTS respostas_quiz (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pontuacao INT NOT NULL,
  nivel_risco VARCHAR(50) NOT NULL,
  data_resposta DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
