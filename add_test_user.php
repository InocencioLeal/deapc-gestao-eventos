<?php
/**
 * Script para adicionar utilizador de teste
 */

require_once __DIR__ . '/includes/db.php';

try {
    $db = openDatabase();
    
    $username = 'teste';
    $password = 'teste123';
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    
    // Verificar se o utilizador já existe
    $stmt = $db->prepare('SELECT id FROM utilizadores WHERE username = :username LIMIT 1');
    $stmt->bindValue(':username', $username, PDO::PARAM_STR);
    $stmt->execute();
    $existente = $stmt->fetch();
    
    if ($existente) {
        echo "Utilizador '$username' já existe.\n";
    } else {
        $sql = 'INSERT INTO utilizadores (username, password, ultimo_acesso) VALUES (:username, :password, NULL)';
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->bindValue(':password', $passwordHash, PDO::PARAM_STR);
        $stmt->execute();
        
        echo "Utilizador de teste criado com sucesso!\n";
        echo "Username: $username\n";
        echo "Password: $password\n";
    }
    
} catch (Throwable $e) {
    echo "Erro ao criar utilizador: " . $e->getMessage() . "\n";
    exit(1);
}
