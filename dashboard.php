<?php
/**
 * DEAPC - Guião W2
 *
 * Dashboard protegido (apenas para utilizadores com sessão iniciada).
 */

session_start();
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/eventos.php';
require_once __DIR__ . '/includes/utilizadores.php';

requireLogin();

$username = $_SESSION['username'] ?? 'Utilizador';
$utilizadorId = (int) ($_SESSION['utilizador_id'] ?? 0);

try {
    $db = openDatabase();
    $isAdmin = isAdmin($db, $utilizadorId);
    
    if ($isAdmin) {
        // Admin vê todos os eventos
        $eventos = listarEventos($db);
    } else {
        // Utilizador comum vê apenas os seus eventos inscritos
        $eventos = obterEventosInscritos($db, $utilizadorId);
    }
} catch (Throwable $e) {
    $eventos = [];
    $erroDb = $e->getMessage();
    $isAdmin = false;
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P12 - Gestão de Eventos - Dashboard</title>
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
                <li><a href="dashboard.php" class="ativo">Dashboard</a></li>
                <?php if ($isAdmin): ?>
                    <li><a href="gerir_utilizadores.php">Gerir Utilizadores</a></li>
                <?php endif; ?>
                <li><a href="logout.php">Logout (<?= htmlspecialchars($username) ?>)</a></li>
            </ul>
        </nav>
    </header>
    <main class="dashboard">
        <section>
            <h1><?= $isAdmin ? 'Dashboard do Administrador' : 'Dashboard do Utilizador' ?></h1>
            <p>Bem-vindo, <strong><?= htmlspecialchars($username) ?></strong>.</p>
            <?php if (!empty($erroDb ?? '')): ?>
                <p class="mensagem mensagem-erro">Erro ao carregar eventos: <?= htmlspecialchars($erroDb) ?></p>
            <?php endif; ?>
            
            <?php if ($isAdmin): ?>
                <h2>Lista de Eventos</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome do Evento</th>
                            <th>Data</th>
                            <th>Local</th>
                            <th>Inscritos</th>
                            <th>Estado</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($eventos as $evento): ?>
                            <?php
                            $inscritos = contarInscricoes($db, (int) $evento['id']);
                            $estado = $inscritos >= (int) $evento['capacidade'] ? 'Esgotado' : 'Ativo';
                            ?>
                            <tr>
                                <td><?= (int) $evento['id'] ?></td>
                                <td><?= htmlspecialchars($evento['nome']) ?></td>
                                <td><?= htmlspecialchars($evento['data']) ?></td>
                                <td><?= htmlspecialchars($evento['local']) ?></td>
                                <td><?= $inscritos ?> / <?= (int) $evento['capacidade'] ?></td>
                                <td><?= htmlspecialchars($estado) ?></td>
                                <td>
                                    <button type="button" class="btn-acao">Ver</button>
                                    <button type="button" class="btn-acao">Editar</button>
                                    <button type="button" class="btn-acao eliminar">Eliminar</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <h2>Meus Eventos Inscritos</h2>
                <?php if (empty($eventos)): ?>
                    <p>Ainda não se inscreveu em nenhum evento.</p>
                    <p><a href="eventos.php" class="btn">Ver Eventos Disponíveis</a></p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Nome do Evento</th>
                                <th>Data</th>
                                <th>Local</th>
                                <th>Data de Inscrição</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($eventos as $evento): ?>
                                <tr>
                                    <td><?= htmlspecialchars($evento['nome']) ?></td>
                                    <td><?= htmlspecialchars($evento['data']) ?></td>
                                    <td><?= htmlspecialchars($evento['local']) ?></td>
                                    <td><?= htmlspecialchars($evento['data_inscricao']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <p><a href="eventos.php" class="btn">Ver Mais Eventos</a></p>
                <?php endif; ?>
            <?php endif; ?>
        </section>
        
        <?php if ($isAdmin): ?>
        <aside>
            <h2>Criar Novo Evento</h2>
            <form>
                <div class="campo">
                    <label for="nome-evento">Nome do Evento:</label>
                    <input type="text" id="nome-evento" value="Feira de Emprego Tech" readonly>
                </div>
                <div class="campo">
                    <label for="data-evento">Data:</label>
                    <input type="text" id="data-evento" value="15/03/2027" readonly>
                </div>
                <div class="campo">
                    <label for="local-evento">Local:</label>
                    <input type="text" id="local-evento" value="Campus Principal" readonly>
                </div>
                <div class="campo">
                    <label for="descricao-evento">Descrição:</label>
                    <textarea id="descricao-evento" rows="4" readonly>Evento de recrutamento para estudantes de tecnologia.</textarea>
                </div>
                <div class="campo">
                    <label for="capacidade-evento">Capacidade:</label>
                    <input type="text" id="capacidade-evento" value="300" readonly>
                </div>
                <div class="campo">
                    <button type="button" class="btn">Criar Evento</button>
                </div>
            </form>
        </aside>
        <?php endif; ?>
    </main>
    <footer>
        <p>&copy; 2026 Gestão de Eventos. Todos os direitos reservados.</p>
        <p>Email: contacto@eventos.pt | Telefone: +351 123 456 789</p>
    </footer>
</body>
</html>

