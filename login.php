<?php
/**
 * DEAPC - Guião W2
 * Autenticação e registo do último acesso.
 */

session_start();

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/utilizadores.php';

$mensagem = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $mensagem = 'Erro: username e password são obrigatórios.';
    } else {
        try {
            $db = openDatabase();
            $user = autenticarUtilizador($db, $username, $password);

            if ($user === null) {
                $mensagem = 'Erro: credenciais inválidas.';
            } else {
                $_SESSION['username'] = $user['username'];
                $_SESSION['utilizador_id'] = (int) $user['id'];

                atualizarUltimoAcesso($db, (int) $user['id']);

                $mensagem = 'Sucesso: login efetuado.';
                header('Location: dashboard.php');
                exit;
            }
        } catch (Throwable $e) {
            $mensagem = 'Erro ao processar o login: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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
                <li><a href="login.php" class="ativo">Login</a></li>
                <li><a href="registo.php">Registo</a></li>
            </ul>
        </nav>
    </header>
    <main class="inscricao" style="max-width: 600px;">
        <h1>Login</h1>

        <?php if ($mensagem !== ''): ?>
            <p class="mensagem <?= str_starts_with($mensagem, 'Sucesso') ? 'mensagem-sucesso' : 'mensagem-erro' ?>">
                <?= htmlspecialchars($mensagem) ?>
            </p>
        <?php endif; ?>

        <form method="post" action="login.php" data-js-validate>
            <div class="campo">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required
                       data-error-required="Indique o username."
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            </div>

            <div class="campo">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required
                       data-error-required="Indique a password.">
            </div>

            <div class="campo">
                <button type="submit" class="btn">Entrar</button>
            </div>
        </form>

        <div style="margin-top: 1rem; display: flex; gap: 1rem; justify-content: center;">
            <a href="index.php" class="btn btn-secundario">Voltar</a>
            <a href="registo.php" class="btn">Registar</a>
        </div>
    </main>
    <script src="scripts/w3.js"></script>
</body>
</html>
