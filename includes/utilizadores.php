<?php
/**
 * DEAPC - Guião W2
 *
 * Funções de negócio para registo e autenticação de utilizadores.
 */

/**
 * Regista um novo utilizador com password encriptada.
 *
 * @return string|null Mensagem de erro ou null se o registo for bem-sucedido
 */
function registarUtilizador(PDO $db, string $username, string $password): ?string
{
    $username = trim($username);

    if ($username === '') {
        return 'O username é obrigatório.';
    }

    if ($password === '') {
        return 'A password é obrigatória.';
    }

    if (strlen($password) < 6) {
        return 'A password deve ter pelo menos 6 caracteres.';
    }

    $stmt = $db->prepare('SELECT id FROM utilizadores WHERE username = :username LIMIT 1');
    $stmt->bindValue(':username', $username, PDO::PARAM_STR);
    $stmt->execute();
    $existente = $stmt->fetch();

    if ($existente !== false) {
        return 'Esse username já está registado.';
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $insert = $db->prepare(
        'INSERT INTO utilizadores (username, password, ultimo_acesso) VALUES (:username, :password, NULL)'
    );
    $insert->bindValue(':username', $username, PDO::PARAM_STR);
    $insert->bindValue(':password', $passwordHash, PDO::PARAM_STR);

    try {
        $insert->execute();
        return null;
    } catch (PDOException $e) {
        return 'Erro ao registar utilizador: ' . $e->getMessage();
    }
}

/**
 * Autentica credenciais e devolve os dados do utilizador.
 *
 * @return array<string, mixed>|null
 */
function autenticarUtilizador(PDO $db, string $username, string $password): ?array
{
    $username = trim($username);

    if ($username === '' || $password === '') {
        return null;
    }

    $stmt = $db->prepare(
        'SELECT id, username, password FROM utilizadores WHERE username = :username LIMIT 1'
    );
    $stmt->bindValue(':username', $username, PDO::PARAM_STR);
    $stmt->execute();
    $utilizador = $stmt->fetch();

    if ($utilizador === false || !password_verify($password, $utilizador['password'])) {
        return null;
    }

    return $utilizador;
}

/**
 * Atualiza o campo `ultimo_acesso` (Ex 8b).
 */
function atualizarUltimoAcesso(PDO $db, int $utilizadorId): void
{
    $agora = date('Y-m-d H:i:s');

    $stmt = $db->prepare('UPDATE utilizadores SET ultimo_acesso = :ultimo_acesso WHERE id = :id');
    $stmt->bindValue(':ultimo_acesso', $agora, PDO::PARAM_STR);
    $stmt->bindValue(':id', $utilizadorId, PDO::PARAM_INT);
    $stmt->execute();
}

/**
 * Verifica se um utilizador é admin.
 */
function isAdmin(PDO $db, int $utilizadorId): bool
{
    $stmt = $db->prepare('SELECT is_admin FROM utilizadores WHERE id = :id LIMIT 1');
    $stmt->bindValue(':id', $utilizadorId, PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch();

    return (bool) ($row['is_admin'] ?? 0);
}

/**
 * Obtém os eventos em que o utilizador está inscrito.
 */
function obterEventosInscritos(PDO $db, int $utilizadorId): array
{
    $stmt = $db->prepare('
        SELECT e.id, e.nome, e.data, e.local, e.descricao, e.capacidade, e.imagem, i.data_inscricao
        FROM eventos e
        JOIN inscricoes i ON e.id = i.evento_id
        WHERE i.utilizador_id = :utilizador_id
        ORDER BY e.data ASC
    ');
    $stmt->bindValue(':utilizador_id', $utilizadorId, PDO::PARAM_INT);
    $stmt->execute();
    
    return $stmt->fetchAll();
}

/**
 * Obtém todos os utilizadores (para admin).
 */
function listarTodosUtilizadores(PDO $db): array
{
    $stmt = $db->query('
        SELECT id, username, is_admin, ultimo_acesso, created_at
        FROM utilizadores
        ORDER BY created_at DESC
    ');
    
    return $stmt->fetchAll();
}

/**
 * Elimina um utilizador (para admin).
 */
function eliminarUtilizador(PDO $db, int $utilizadorId): bool
{
    $stmt = $db->prepare('DELETE FROM utilizadores WHERE id = :id');
    $stmt->bindValue(':id', $utilizadorId, PDO::PARAM_INT);
    
    return $stmt->execute();
}

/**
 * Promove ou remove privilégios de admin de um utilizador.
 */
function toggleAdmin(PDO $db, int $utilizadorId, bool $isAdmin): bool
{
    $stmt = $db->prepare('UPDATE utilizadores SET is_admin = :is_admin WHERE id = :id');
    $stmt->bindValue(':is_admin', $isAdmin ? 1 : 0, PDO::PARAM_INT);
    $stmt->bindValue(':id', $utilizadorId, PDO::PARAM_INT);
    
    return $stmt->execute();
}
