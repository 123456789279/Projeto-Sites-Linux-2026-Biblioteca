-- ===============================================
-- PROJETO BIBLIOTECA - IFRN
-- Arquivo: biblioteca.sql
-- Descricao: Criacao do banco banco e das tabelas
-- ===============================================

CREATE DATABASE IF NOT EXISTS biblioteca
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE biblioteca;

-- ===============================================
-- Tabela: autores
-- ===============================================

CREATE TABLE IF NOT EXISTS autores (
    id_autor INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    nacionalidade VARCHAR(100),
    data_nascimento Date
) ENGINE=InnoDB;

-- ===============================================
-- Tabela: Livros
-- ===============================================

CREATE TABLE IF NOT EXISTS livros (
    id_livro INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    isbn VARCHAR(20) UNIQUE,
    ano_publicacao SMALLINT UNSIGNED,
    id_autor INT NOT NULL,
    CONSTRAINT fk_livros_autores
        FOREIGN KEY (id_autor)
        REFERENCES autores(id_autor)
) ENGINE=InnoDB;
