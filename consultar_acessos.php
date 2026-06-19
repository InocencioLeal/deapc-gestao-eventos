<?php
session_start();

require_once __DIR__ . '/includes/db.php';

// (Opcional, recomendado) Verifica se o utilizador está autenticado
if (!isset($_SESSION['username'])) {
    $mensagem = 'Acesso restrito: faça login para consultar os registos de acesso.';
    echo '<!DOCTYPE html><html lang="pt-PT"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>Consultar Acessos</title>';
    echo '<style>
        body{font-family:Segoe UI,Tahoma,Geneva,Verdana,sans-serif;padding:2rem;background:#f4f4f4;color:#333}
        .box{background:#fff;border:1px solid #ddd;border-radius:8px;padding:1rem;max-width:900px;margin:0 auto}
        .mensagem-erro{background-color:#fdecea;color:#c0392b;border:1px solid #e74c3c;padding:.75rem 1rem;border-radius:4px;font-weight:600}
    </style></head><body>';
    echo '<div class="box"><p class="mensagem-erro">' . htmlspecialchars($mensagem) . '</p>';
    echo '<p><a href="login.php" style="color:#3498db;text-decoration:none">Ir para login</a></p>';
    echo '</div></body></html>';
    exit;
}

try {
    $db = openDatabase();
    $sql = 'SELECT id, username, ultimo_acesso FROM utilizadores';
    $result = $db->query($sql);
} catch (Throwable $e) {
    $mensagemErro = 'Erro ao consultar a tabela utilizadores: ' . $e->getMessage();
    echo '<!DOCTYPE html><html lang="pt-PT"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>Consultar Acessos</title>';
    echo '<style>
        body{font-family:Segoe UI,Tahoma,Geneva,Verdana,sans-serif;padding:2rem;background:#f4f4f4;color:#333}
        .box{background:#fff;border:1px solid #ddd;border-radius:8px;padding:1rem;max-width:900px;margin:0 auto}
        .mensagem-erro{background-color:#fdecea;color:#c0392b;border:1px solid #e74c3c;padding:.75rem 1rem;border-radius:4px;font-weight:600}
    </style></head><body>';
    echo '<div class="box"><p class="mensagem-erro">' . htmlspecialchars($mensagemErro) . '</p></div></body></html>';
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Registos de Acesso</title>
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
                <?php require_once __DIR__ . '/includes/utilizadores.php'; if (isAdmin($db, (int)($_SESSION['utilizador_id'] ?? 0))): ?>
                    <li><a href="gerir_utilizadores.php">Gerir Utilizadores</a></li>
                <?php endif; ?>
                <li><a href="consultar_acessos.php" class="ativo">Consultar Acessos</a></li>
                <li><a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['username'] ?? '') ?>)</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section>
            <h1>Consultar Registos de Acesso</h1>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Último Acesso</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($row = $result->fetch()) {
                        ?>
                        <tr>
                            <td><?= (int) $row['id'] ?></td>
                            <td><?= htmlspecialchars((string) $row['username']) ?></td>
                            <td><?= htmlspecialchars((string) ($row['ultimo_acesso'] ?? '')) ?></td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 Gestão de Eventos. Todos os direitos reservados.</p>
        <p>Email: contacto@eventos.pt | Telefone: +351 123 456 789</p>
    </footer>
</body>
</html>
