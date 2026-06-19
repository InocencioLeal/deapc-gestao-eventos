<?php
/**
 * DEAPC - Guião W2
 *
 * Catálogo de eventos (público). Os detalhes/inscrição são protegidos.
 */

session_start();

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/eventos.php';
require_once __DIR__ . '/includes/utilizadores.php';

$isAutenticado = isset($_SESSION['utilizador_id']);

try {
    $db = openDatabase();
    $eventos = listarEventos($db);
} catch (Throwable $e) {
    $eventos = [];
    $erroDb = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P12 - Gestão de Eventos - Catálogo</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <header>
        <a href="index.php" class="logo">Gestão de Eventos</a>
        <input type="checkbox" id="nav-toggle" class="nav-toggle">
        <label for="nav-toggle" class="nav-label">Menu</label>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="eventos.php" class="ativo">Eventos</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <?php if ($isAutenticado && isAdmin($db, (int)($_SESSION['utilizador_id'] ?? 0))): ?>
                    <li><a href="gerir_utilizadores.php">Gerir Utilizadores</a></li>
                <?php endif; ?>
                <?php if ($isAutenticado): ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="registo.php">Registo</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    <main>
        <section class="titulo-eventos">
            <h1>Catálogo de Eventos</h1>
            <p>Descubra os eventos disponíveis e inscreva-se.</p>
        </section>
        <?php if (!empty($erroDb ?? '')): ?>
            <section>
                <p class="mensagem mensagem-erro">Erro ao carregar eventos: <?= htmlspecialchars($erroDb) ?></p>
            </section>
        <?php endif; ?>

        <section class="cartoes-eventos">
            <?php foreach ($eventos as $evento): ?>
                <article class="cartao-evento">
                    <?php if (!empty($evento['imagem'])): ?>
                        <img src="<?= htmlspecialchars($evento['imagem']) ?>" alt="<?= htmlspecialchars($evento['nome']) ?>">
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($evento['nome']) ?></h3>
                    <p><strong>Data:</strong> <?= htmlspecialchars($evento['data']) ?></p>
                    <p><strong>Local:</strong> <?= htmlspecialchars($evento['local']) ?></p>
                    <a href="detalhes.php?id=<?= (int) $evento['id'] ?>" class="btn">Saber Mais</a>
                </article>
            <?php endforeach; ?>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 Gestão de Eventos. Todos os direitos reservados.</p>
        <p>Email: contacto@eventos.pt | Telefone: +351 123 456 789</p>
    </footer>
</body>
</html>

