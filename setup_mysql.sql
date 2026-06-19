-- DEAPC - Gestão de Eventos
-- Script de setup para MySQL/XAMPP

-- Criar base de dados
CREATE DATABASE IF NOT EXISTS eventos_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eventos_db;

-- Tabela utilizadores
CREATE TABLE IF NOT EXISTS utilizadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    ultimo_acesso DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela eventos
CREATE TABLE IF NOT EXISTS eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    data DATE NOT NULL,
    local VARCHAR(255) NOT NULL,
    descricao TEXT NOT NULL,
    capacidade INT NOT NULL,
    imagem VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela inscricoes
CREATE TABLE IF NOT EXISTS inscricoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilizador_id INT NOT NULL,
    evento_id INT NOT NULL,
    data_inscricao DATETIME NOT NULL,
    UNIQUE KEY unique_inscricao (utilizador_id, evento_id),
    FOREIGN KEY (utilizador_id) REFERENCES utilizadores(id) ON DELETE CASCADE,
    FOREIGN KEY (evento_id) REFERENCES eventos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir utilizador admin (password: admin123)
INSERT INTO utilizadores (username, password, ultimo_acesso) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW())
ON DUPLICATE KEY UPDATE username=username;

-- Inserir eventos com dados realistas
INSERT INTO eventos (nome, data, local, descricao, capacidade, imagem) VALUES
('Web Summit 2026', '2026-11-12', 'Altice Arena, Lisboa', 'O maior evento de tecnologia da Europa, reunindo líderes tech, startups e inovadores de todo o mundo.', 50000, 'images/evento1.svg'),
('Conferência de Inteligência Artificial', '2026-09-20', 'Centro de Congressos de Lisboa', 'Conferência focada nas últimas tendências em IA, machine learning e automação inteligente.', 1200, 'images/evento2.svg'),
('Workshop de UX Design', '2026-10-15', 'Sala de Workshops, Porto', 'Workshop prático sobre design de experiência do utilizador, prototipagem e testes com utilizadores.', 80, 'images/evento3.svg'),
('Hackathon Portugal 2026', '2026-08-01', 'Fábrica de Startups, Lisboa', 'Maratona de programação de 48 horas para desenvolver soluções inovadoras para desafios reais.', 300, 'images/evento4.svg'),
('Summit de E-commerce', '2026-12-05', 'Hotel Sheraton, Lisboa', 'Evento dedicado às tendências de comércio eletrónico, marketing digital e logística.', 500, 'images/evento1.svg'),
('Festival de Criatividade', '2026-07-20', 'Culturgest, Lisboa', 'Festival que celebra a criatividade em todas as suas formas: design, arte, música e tecnologia.', 2000, 'images/evento2.svg')
ON DUPLICATE KEY UPDATE nome=nome;
