<?php
/**
 * DEAPC - Guião W2
 *
 * Página de registo de novos utilizadores.
 */

session_start();

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/utilizadores.php';

$mensagemErro = '';
$mensagemSucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmarPassword = $_POST['confirmar_password'] ?? '';

    if ($password !== $confirmarPassword) {
        $mensagemErro = 'As passwords não coincidem.';
    } else {
        try {
            $db = openDatabase();
            $erro = registarUtilizador($db, $username, $password);

            if ($erro === null) {
                $mensagemSucesso = 'Registo concluído com sucesso. Já pode iniciar sessão.';
            } else {
                $mensagemErro = $erro;
            }
        } catch (Throwable $e) {
            $mensagemErro = 'Erro ao processar o registo: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P12 - Gestão de Eventos - Registo</title>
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
                <li><a href="eventos.php">Eventos</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="registo.php" class="ativo">Registo</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section class="inscricao">
            <h1>Registo de Utilizador</h1>
            <p>Crie uma conta para aceder à plataforma.</p>

            <?php if ($mensagemErro !== ''): ?>
                <p class="mensagem mensagem-erro"><?= htmlspecialchars($mensagemErro) ?></p>
            <?php endif; ?>

            <?php if ($mensagemSucesso !== ''): ?>
                <p class="mensagem mensagem-sucesso"><?= htmlspecialchars($mensagemSucesso) ?></p>
            <?php endif; ?>

            <form method="post" action="registo.php" data-js-validate>
                <div class="campo">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required
                           data-error-required="Indique um username."
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                </div>
                <div class="campo">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required minlength="6"
                           data-error-required="Indique uma password."
                           data-error-minlength="A password deve ter pelo menos 6 caracteres.">
                </div>
                <div class="campo">
                    <label for="confirmar_password">Confirmar Password:</label>
                    <input type="password" id="confirmar_password" name="confirmar_password" required minlength="6"
                           data-match="#password"
                           data-error-required="Confirme a password."
                           data-error-minlength="A confirmacao deve ter pelo menos 6 caracteres."
                           data-error-match="As passwords nao coincidem.">
                </div>
                <div class="campo">
                    <button type="submit" class="btn">Registar</button>
                </div>
            </form>

            <p>Já tem conta? <a href="login.php">Iniciar sessão</a></p>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 Gestão de Eventos. Todos os direitos reservados.</p>
        <p>Email: contacto@eventos.pt | Telefone: +351 123 456 789</p>
    </footer>
    <script src="scripts/w3.js"></script>
</body>
</html>
