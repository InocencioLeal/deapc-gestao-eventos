<?php
/**
 * DEAPC - Gestão de Utilizadores (Admin)
 * Página para administrador gerir utilizadores
 */

session_start();
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/utilizadores.php';

requireLogin();

$utilizadorId = (int) ($_SESSION['utilizador_id'] ?? 0);
$username = $_SESSION['username'] ?? 'Utilizador';

try {
    $db = openDatabase();
    
    // Verificar se é admin
    if (!isAdmin($db, $utilizadorId)) {
        header('Location: dashboard.php');
        exit;
    }
    
    $mensagem = '';
    
    // Processar ações POST
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        $acao = $_POST['acao'] ?? '';
        $targetId = (int) ($_POST['utilizador_id'] ?? 0);
        
        if ($targetId === $utilizadorId) {
            $mensagem = 'Erro: não pode eliminar ou alterar o seu próprio utilizador.';
        } elseif ($acao === 'eliminar') {
            if (eliminarUtilizador($db, $targetId)) {
                $mensagem = 'Utilizador eliminado com sucesso.';
            } else {
                $mensagem = 'Erro ao eliminar utilizador.';
            }
        } elseif ($acao === 'toggle_admin') {
            $novoAdmin = ($_POST['is_admin'] ?? '0') === '1';
            if (toggleAdmin($db, $targetId, $novoAdmin)) {
                $mensagem = 'Privilégios de admin atualizados com sucesso.';
            } else {
                $mensagem = 'Erro ao atualizar privilégios de admin.';
            }
        }
    }
    
    $utilizadores = listarTodosUtilizadores($db);
} catch (Throwable $e) {
    $mensagem = 'Erro: ' . $e->getMessage();
    $utilizadores = [];
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Utilizadores</title>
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
                <li><a href="gerir_utilizadores.php" class="ativo">Gerir Utilizadores</a></li>
                <li><a href="logout.php">Logout (<?= htmlspecialchars($username) ?>)</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section>
            <h1>Gestão de Utilizadores</h1>
            <p>Gerir todos os utilizadores registados no sistema.</p>
            
            <?php if ($mensagem !== ''): ?>
                <p class="mensagem <?= str_starts_with($mensagem, 'Sucesso') || str_starts_with($mensagem, 'Utilizador') || str_starts_with($mensagem, 'Privilégios') ? 'mensagem-sucesso' : 'mensagem-erro' ?>">
                    <?= htmlspecialchars($mensagem) ?>
                </p>
            <?php endif; ?>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Admin</th>
                        <th>Último Acesso</th>
                        <th>Data de Criação</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($utilizadores as $utilizador): ?>
                        <tr>
                            <td><?= (int) $utilizador['id'] ?></td>
                            <td><?= htmlspecialchars($utilizador['username']) ?></td>
                            <td><?= (int) $utilizador['is_admin'] ? 'Sim' : 'Não' ?></td>
                            <td><?= htmlspecialchars($utilizador['ultimo_acesso'] ?? 'Nunca') ?></td>
                            <td><?= htmlspecialchars($utilizador['created_at'] ?? '') ?></td>
                            <td>
                                <?php if ((int) $utilizador['id'] !== $utilizadorId): ?>
                                    <form method="post" style="display: inline;">
                                        <input type="hidden" name="acao" value="toggle_admin">
                                        <input type="hidden" name="utilizador_id" value="<?= (int) $utilizador['id'] ?>">
                                        <input type="hidden" name="is_admin" value="<?= (int) $utilizador['is_admin'] ? '0' : '1' ?>">
                                        <button type="submit" class="btn-acao">
                                            <?= (int) $utilizador['is_admin'] ? 'Remover Admin' : 'Tornar Admin' ?>
                                        </button>
                                    </form>
                                    <form method="post" style="display: inline;" onsubmit="return confirm('Tem a certeza que deseja eliminar este utilizador?');">
                                        <input type="hidden" name="acao" value="eliminar">
                                        <input type="hidden" name="utilizador_id" value="<?= (int) $utilizador['id'] ?>">
                                        <button type="submit" class="btn-acao eliminar">Eliminar</button>
                                    </form>
                                <?php else: ?>
                                    <em>(Você)</em>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div style="margin-top: 2rem;">
                <a href="dashboard.php" class="btn btn-secundario">Voltar ao Dashboard</a>
            </div>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 Gestão de Eventos. Todos os direitos reservados.</p>
        <p>Email: contacto@eventos.pt | Telefone: +351 123 456 789</p>
    </footer>
</body>
</html>
