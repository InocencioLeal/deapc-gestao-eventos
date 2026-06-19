<?php
/**
 * DEAPC - Guião W2
 *
 * Script utilitário para inicializar a base de dados MySQL/XAMPP
 * e garantir a existência das tabelas necessárias.
 */

require_once __DIR__ . '/includes/db.php';

/**
 * Cria a tabela `utilizadores` caso ainda não exista.
 */
function createUtilizadoresTable(PDO $db): void
{
    $sql = <<<SQL
CREATE TABLE IF NOT EXISTS utilizadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    is_admin TINYINT(1) DEFAULT 0,
    ultimo_acesso DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;

    $db->exec($sql);
}

/**
 * Tabela `eventos` (catálogo).
 */
function createEventosTable(PDO $db): void
{
    $sql = <<<SQL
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
SQL;

    $db->exec($sql);
}

/**
 * Tabela `inscricoes` (associação utilizador-evento).
 */
function createInscricoesTable(PDO $db): void
{
    $sql = <<<SQL
CREATE TABLE IF NOT EXISTS inscricoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilizador_id INT NOT NULL,
    evento_id INT NOT NULL,
    data_inscricao DATETIME NOT NULL,
    UNIQUE KEY unique_inscricao (utilizador_id, evento_id),
    FOREIGN KEY (utilizador_id) REFERENCES utilizadores(id) ON DELETE CASCADE,
    FOREIGN KEY (evento_id) REFERENCES eventos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;

    $db->exec($sql);
}

/**
 * Insere eventos base se a tabela estiver vazia.
 */
function seedEventos(PDO $db): void
{
    $stmt = $db->query('SELECT COUNT(1) AS total FROM eventos');
    $row = $stmt->fetch();
    $total = (int) ($row['total'] ?? 0);
    
    if ($total > 0) {
        return;
    }

    $sql = <<<SQL
INSERT INTO eventos (nome, data, local, descricao, capacidade, imagem) VALUES
('Web Summit 2026', '2026-11-12', 'Altice Arena, Lisboa', 'O maior evento de tecnologia da Europa, reunindo líderes tech, startups e inovadores de todo o mundo.', 50000, 'images/evento1.svg'),
('Conferência de Inteligência Artificial', '2026-09-20', 'Centro de Congressos de Lisboa', 'Conferência focada nas últimas tendências em IA, machine learning e automação inteligente.', 1200, 'images/evento2.svg'),
('Workshop de UX Design', '2026-10-15', 'Sala de Workshops, Porto', 'Workshop prático sobre design de experiência do utilizador, prototipagem e testes com utilizadores.', 80, 'images/evento3.svg'),
('Hackathon Portugal 2026', '2026-08-01', 'Fábrica de Startups, Lisboa', 'Maratona de programação de 48 horas para desenvolver soluções inovadoras para desafios reais.', 300, 'images/evento4.svg'),
('Summit de E-commerce', '2026-12-05', 'Hotel Sheraton, Lisboa', 'Evento dedicado às tendências de comércio eletrónico, marketing digital e logística.', 500, 'images/evento1.svg'),
('Festival de Criatividade', '2026-07-20', 'Culturgest, Lisboa', 'Festival que celebra a criatividade em todas as suas formas: design, arte, música e tecnologia.', 2000, 'images/evento2.svg');
SQL;

    $db->exec($sql);
}

/**
 * Insere utilizador admin se não existir.
 */
function seedAdminUser(PDO $db): void
{
    $stmt = $db->query('SELECT COUNT(1) AS total FROM utilizadores WHERE username = "admin"');
    $row = $stmt->fetch();
    $total = (int) ($row['total'] ?? 0);
    
    if ($total > 0) {
        return;
    }

    $passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
    $sql = 'INSERT INTO utilizadores (username, password, is_admin, ultimo_acesso) VALUES (:username, :password, 1, NULL)';
    $stmt = $db->prepare($sql);
    $stmt->bindValue(':username', 'admin', PDO::PARAM_STR);
    $stmt->bindValue(':password', $passwordHash, PDO::PARAM_STR);
    $stmt->execute();
}

try {
    // Primeiro conectar sem especificar a base de dados para criar a DB
    $config = getDatabaseConfig();
    $dsn = sprintf(
        'mysql:host=%s;charset=%s',
        $config['host'],
        $config['charset']
    );
    $pdo = new PDO($dsn, $config['username'], $config['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Criar a base de dados se não existir
    $pdo->exec("CREATE DATABASE IF NOT EXISTS {$config['dbname']} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Base de dados criada com sucesso.\n";
    
    // Agora conectar à base de dados específica
    $db = openDatabase();
    createUtilizadoresTable($db);
    createEventosTable($db);
    createInscricoesTable($db);
    seedEventos($db);
    seedAdminUser($db);

    echo "Tabelas prontas: `utilizadores`, `eventos`, `inscricoes`.\n";
    echo "Utilizador admin criado (username: admin, password: admin123).\n";
} catch (Throwable $e) {
    http_response_code(500);
    echo "Falha no setup da base de dados: " . $e->getMessage() . "\n";
    exit(1);
}
