<?php
// 1) Ativação de erros/debug no topo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Mensagens simples para testar o fluxo do formulário
echo "<pre>";

// 2) Debug temporário com os dados recebidos via $_POST
$debugUsername = $_POST['username'] ?? '';
$debugPassword = $_POST['password'] ?? '';
echo "DEBUG: request_method=" . ($_SERVER['REQUEST_METHOD'] ?? '') . PHP_EOL;
echo "DEBUG: username recebido=" . $debugUsername . PHP_EOL;
echo "DEBUG: password recebida=" . ($debugPassword !== '' ? str_repeat('*', strlen($debugPassword)) : '') . PHP_EOL;

// 3) Verificar requisição e campos obrigatórios
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    echo "Erro: esta página aceita apenas POST." . PHP_EOL;
    echo "</pre>";
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    echo "Erro: username e password não podem estar vazios." . PHP_EOL;
    echo "</pre>";
    exit;
}

try {
    // 4) Conectar à base de dados `aplicacao.db`
    $dbPath = __DIR__ . DIRECTORY_SEPARATOR . 'aplicacao.db';
    $db = new SQLite3($dbPath);
    $db->exec('PRAGMA foreign_keys = ON;');

    // 5) SELECT com Prepared Statements para verificar se o username já existe
    $stmt = $db->prepare('SELECT id FROM utilizadores WHERE username = :username LIMIT 1');
    $stmt->bindValue(':username', $username, SQLITE3_TEXT);
    $res = $stmt->execute();
    $existsRow = $res ? $res->fetchArray(SQLITE3_ASSOC) : false;

    if ($existsRow !== false && $existsRow !== null) {
        echo "Erro: O username já existe!" . PHP_EOL;
        echo "</pre>";
        exit;
    }

    // Hash seguro da password
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // INSERT com Prepared Statements
    $insert = $db->prepare(
        'INSERT INTO utilizadores (username, password, ultimo_acesso) VALUES (:username, :password, NULL)'
    );
    $insert->bindValue(':username', $username, SQLITE3_TEXT);
    $insert->bindValue(':password', $passwordHash, SQLITE3_TEXT);

    $ok = $insert->execute();
    if ($ok === false) {
        throw new RuntimeException('Erro ao inserir utilizador: ' . $db->lastErrorMsg());
    }

    echo "OK: utilizador inserido com sucesso." . PHP_EOL;
} catch (Throwable $e) {
    echo "Erro (exceção): " . $e->getMessage() . PHP_EOL;
}

echo "</pre>";

