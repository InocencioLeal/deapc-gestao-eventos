<?php
/**
 * DEAPC - Guião W2
 *
 * Detalhes do evento + formulário de inscrição (protegido).
 */

session_start();
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/eventos.php';
require_once __DIR__ . '/includes/utilizadores.php';

requireLogin();

$username = $_SESSION['username'] ?? 'Utilizador';
$utilizadorId = (int) ($_SESSION['utilizador_id'] ?? 0);

$eventoId = (int) ($_GET['id'] ?? 0);
if ($eventoId <= 0) {
    header('Location: eventos.php');
    exit;
}

$mensagemErro = '';
$mensagemSucesso = '';

try {
    $db = openDatabase();
    $evento = obterEvento($db, $eventoId);
    if ($evento === null) {
        header('Location: eventos.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $erro = inscreverEmEvento($db, $utilizadorId, $eventoId);
        if ($erro === null) {
            $mensagemSucesso = 'Inscrição registada com sucesso.';
        } else {
            $mensagemErro = $erro;
        }
    }

    $inscritos = contarInscricoes($db, $eventoId);
} catch (Throwable $e) {
    $mensagemErro = 'Erro ao carregar o evento: ' . $e->getMessage();
    $evento = null;
    $inscritos = 0;
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P12 - Gestão de Eventos - Detalhes</title>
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
                <?php if (isAdmin($db, $utilizadorId)): ?>
                    <li><a href="gerir_utilizadores.php">Gerir Utilizadores</a></li>
                <?php endif; ?>
                <li><a href="logout.php">Logout (<?= htmlspecialchars($username) ?>)</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section class="detalhes-evento">
            <?php if ($evento !== null): ?>
                <h1><?= htmlspecialchars($evento['nome']) ?></h1>
                <?php if (!empty($evento['imagem'])): ?>
                    <img src="<?= htmlspecialchars($evento['imagem']) ?>" alt="<?= htmlspecialchars($evento['nome']) ?>">
                <?php endif; ?>
            <?php endif; ?>
            <h2>Informação do Evento</h2>
            <?php if ($evento !== null): ?>
                <p><strong>Data:</strong> <?= htmlspecialchars($evento['data']) ?></p>
                <p><strong>Local:</strong> <?= htmlspecialchars($evento['local']) ?></p>
                <p><strong>Capacidade:</strong> <?= (int) $evento['capacidade'] ?> participantes</p>
                <p><strong>Inscritos:</strong> <?= (int) $inscritos ?> / <?= (int) $evento['capacidade'] ?></p>
                <p><strong>Preço:</strong> Gratuito</p>
            <?php endif; ?>
            <h2>Descrição</h2>
            <?php if ($evento !== null): ?>
                <p><?= htmlspecialchars($evento['descricao']) ?></p>
            <?php endif; ?>
        </section>
        <section class="inscricao">
            <h2>Formulário de Inscrição</h2>
            <?php if ($mensagemErro !== ''): ?>
                <p class="mensagem mensagem-erro"><?= htmlspecialchars($mensagemErro) ?></p>
            <?php endif; ?>

            <?php if ($mensagemSucesso !== ''): ?>
                <p class="mensagem mensagem-sucesso"><?= htmlspecialchars($mensagemSucesso) ?></p>
            <?php endif; ?>

            <form method="post" action="detalhes.php?id=<?= (int) $eventoId ?>" data-js-validate>
                <div class="campo">
                    <label for="nome">Utilizador:</label>
                    <input type="text" id="nome" value="<?= htmlspecialchars($username) ?>" readonly>
                </div>
                <div class="campo">
                    <label for="email">Email:</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        placeholder="Introduza o seu email"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        data-error-required="Indique o seu email."
                        data-error-email="Introduza um email valido.">
                </div>
                <div class="campo">
                    <button type="submit" class="btn">Confirmar Inscrição</button>
                </div>
            </form>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 Gestão de Eventos. Todos os direitos reservados.</p>
        <p>Email: contacto@eventos.pt | Telefone: +351 123 456 789</p>
    </footer>
    <script src="scripts/w3.js"></script>
</body>
</html>

