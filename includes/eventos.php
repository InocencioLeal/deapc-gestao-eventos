<?php
/**
 * DEAPC - Guião W2
 *
 * Acesso a dados: eventos e inscrições.
 */

/**
 * Devolve todos os eventos (ordenados por data).
 *
 * @return array<int, array<string, mixed>>
 */
function listarEventos(PDO $db): array
{
    $stmt = $db->query('SELECT id, nome, data, local, descricao, capacidade, imagem FROM eventos ORDER BY data ASC');
    return $stmt->fetchAll();
}

/**
 * Obtém 1 evento por id.
 *
 * @return array<string, mixed>|null
 */
function obterEvento(PDO $db, int $eventoId): ?array
{
    $stmt = $db->prepare('SELECT id, nome, data, local, descricao, capacidade, imagem FROM eventos WHERE id = :id');
    $stmt->bindValue(':id', $eventoId, PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch();

    return $row ?: null;
}

/**
 * Conta inscrições de um evento.
 */
function contarInscricoes(PDO $db, int $eventoId): int
{
    $stmt = $db->prepare('SELECT COUNT(1) AS total FROM inscricoes WHERE evento_id = :evento_id');
    $stmt->bindValue(':evento_id', $eventoId, PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch();

    return (int) ($row['total'] ?? 0);
}

/**
 * Regista inscrição do utilizador num evento (evita duplicados).
 *
 * @return string|null Mensagem de erro ou null se OK
 */
function inscreverEmEvento(PDO $db, int $utilizadorId, int $eventoId): ?string
{
    // Verifica capacidade
    $evento = obterEvento($db, $eventoId);
    if ($evento === null) {
        return 'Evento inválido.';
    }

    $inscritos = contarInscricoes($db, $eventoId);
    if ($inscritos >= (int) $evento['capacidade']) {
        return 'Este evento já atingiu a capacidade máxima.';
    }

    // Evita duplicados (também existe UNIQUE na tabela, mas aqui damos mensagem amigável)
    $check = $db->prepare('SELECT id FROM inscricoes WHERE utilizador_id = :u AND evento_id = :e LIMIT 1');
    $check->bindValue(':u', $utilizadorId, PDO::PARAM_INT);
    $check->bindValue(':e', $eventoId, PDO::PARAM_INT);
    $check->execute();
    $existe = $check->fetch();

    if ($existe !== false) {
        return 'Já está inscrito neste evento.';
    }

    $stmt = $db->prepare(
        'INSERT INTO inscricoes (utilizador_id, evento_id, data_inscricao) VALUES (:u, :e, :d)'
    );
    $stmt->bindValue(':u', $utilizadorId, PDO::PARAM_INT);
    $stmt->bindValue(':e', $eventoId, PDO::PARAM_INT);
    $stmt->bindValue(':d', date('Y-m-d H:i:s'), PDO::PARAM_STR);

    try {
        $stmt->execute();
        return null;
    } catch (PDOException $e) {
        return 'Erro ao registar inscrição: ' . $e->getMessage();
    }
}

