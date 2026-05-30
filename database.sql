CREATE DATABASE IF NOT EXISTS biblioteca_acervo
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE biblioteca_acervo;

CREATE TABLE IF NOT EXISTS livros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(120) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    ano_publicacao INT NOT NULL,
    categoria VARCHAR(80) NOT NULL,
    status ENUM('Disponível', 'Emprestado') NOT NULL DEFAULT 'Disponível',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO livros (titulo, autor, ano_publicacao, categoria, status)
SELECT 'Dom Casmurro', 'Machado de Assis', 1899, 'Romance', 'Disponível'
WHERE (SELECT COUNT(*) FROM livros) = 0;

INSERT INTO livros (titulo, autor, ano_publicacao, categoria, status)
SELECT 'O Pequeno Príncipe', 'Antoine de Saint-Exupéry', 1943, 'Literatura infantojuvenil', 'Disponível'
WHERE (SELECT COUNT(*) FROM livros) = 1;

INSERT INTO livros (titulo, autor, ano_publicacao, categoria, status)
SELECT 'Capitães da Areia', 'Jorge Amado', 1937, 'Romance social', 'Emprestado'
WHERE (SELECT COUNT(*) FROM livros) = 2;
