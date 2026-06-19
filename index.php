<?php
require_once __DIR__ . '/includes/db.php';

$totalEventos = 0;
$totalInscricoes = 0;
$totalLocais = 0;

try {
    $db = openDatabase();
    
    // Total de eventos
    $stmt = $db->query('SELECT COUNT(1) AS total FROM eventos');
    $row = $stmt->fetch();
    $totalEventos = (int) ($row['total'] ?? 0);
    
    // Total de inscrições
    $stmt = $db->query('SELECT COUNT(1) AS total FROM inscricoes');
    $row = $stmt->fetch();
    $totalInscricoes = (int) ($row['total'] ?? 0);
    
    // Total de locais únicos
    $stmt = $db->query('SELECT COUNT(DISTINCT local) AS total FROM eventos');
    $row = $stmt->fetch();
    $totalLocais = (int) ($row['total'] ?? 0);
} catch (Throwable $e) {
    // Em caso de erro, mantém valores a 0
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P12 - Gestão de Eventos - Início</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <header>
        <a href="index.php" class="logo">Gestão de Eventos</a>
        <input type="checkbox" id="nav-toggle" class="nav-toggle">
        <label for="nav-toggle" class="nav-label">Menu</label>
        <nav>
            <ul>
                <li><a href="index.php" class="ativo">Home</a></li>
                <li><a href="eventos.php">Eventos</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <?php if (isset($_SESSION['utilizador_id']) && isAdmin($db ?? null, (int)$_SESSION['utilizador_id'])): ?>
                    <li><a href="gerir_utilizadores.php">Gerir Utilizadores</a></li>
                <?php endif; ?>
                <?php if (isset($_SESSION['utilizador_id'])): ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="registo.php">Registo</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    <main>
        <section class="banner">
            <h1>Bem-vindo à Gestão de Eventos</h1>
            <p>Descubra e participe nos melhores eventos da região.</p>
        </section>
        <section class="boas-vindas">
            <h2>Plataforma de Gestão de Eventos</h2>
            <p>A nossa plataforma permite-lhe descobrir, inscrever-se e gerir eventos de forma simples e eficiente.</p>
            <ul class="lista-resumo">
                <li><strong><?= $totalEventos ?></strong> eventos ativos</li>
                <li><strong><?= $totalInscricoes ?></strong> participantes inscritos</li>
                <li><strong><?= $totalLocais ?></strong> locais parceiros</li>
            </ul>
        </section>
        <section class="projeto-grupo">
            <div class="projeto-cabecalho">
                <div>
                    <h2>Projeto DEAPC</h2>
                    <p>Consulta rapida sobre o projeto e os elementos do grupo.</p>
                </div>
                <button
                    type="button"
                    class="btn btn-secundario"
                    data-js-toggle
                    data-target="#info-projeto"
                    data-show-text="Mostrar detalhes"
                    data-hide-text="Ocultar detalhes"
                    aria-controls="info-projeto"
                    aria-expanded="false">
                    Mostrar detalhes
                </button>
            </div>
            <div id="info-projeto" class="projeto-info" hidden>
                <p><strong>Descricao:</strong> projeto web de gestao de eventos desenvolvido no ambito da UC de Desenvolvimento de Aplicacoes Computacionais do ISEP.</p>
                <p><strong>Elementos do grupo:</strong></p>
                <ul>
                    <li>Guilherme Monteiro - 1251000</li>
                    <li>Henrique Pinto - 1251040</li>
                    <li>Inocêncio Leal - 1251066</li>
                </ul>
            </div>
        </section>
        <section class="cta">
            <a href="eventos.php" class="btn">Ver Próximos Eventos</a>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 Gestão de Eventos. Todos os direitos reservados.</p>
        <p>Email: contacto@eventos.pt | Telefone: +351 123 456 789</p>
    </footer>
    <script src="scripts/w3.js"></script>
</body>
</html>
