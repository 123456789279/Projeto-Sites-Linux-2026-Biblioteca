-- ========================================
-- PROJETO BIBLIOTECA - IFRN
-- Arquivo: dados_teste.sql
-- Descricao: Insercao de dados de exemplo
-- ========================================

USE biblioteca;

-- ========================================
-- Inserindo autores
-- ========================================

INSERT INTO autores
    (id_autor, nome, nacionalidade, data_nascimento)
VALUES
    (1, 'Machado de Assis', 'Brasileira (Brasil)', '1839-06-21'),
    (2, 'J. K. Rowling', 'Britanica', '1965-07-31'),
    (3, 'George Orwell', 'Britanico', '1903-06-25');

-- ========================================
-- Inserindo Livros
-- ========================================

INSERT INTO livros
    (id_livro, titulo, isbn, ano_publicacao, id_autor)
VALUES
    (1, 'Dom Casmurro', '9788535910663', 1899, 1),
    (2, 'Harry Potter e a Pedra Filisofal', '9788532511010', 1997, 2),
    (3, '1984', '9788535914849', 1949, 3);
