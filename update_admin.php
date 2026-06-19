<?php
/**
 * Script para atualizar o utilizador admin com is_admin = 1
 */

require_once __DIR__ . '/includes/db.php';

try {
    $db = openDatabase();
    
    // Adicionar coluna is_admin se não existir
    $db->exec("ALTER TABLE utilizadores ADD COLUMN IF NOT EXISTS is_admin TINYINT(1) DEFAULT 0");
    
    // Atualizar admin para is_admin = 1
    $stmt = $db->prepare('UPDATE utilizadores SET is_admin = 1 WHERE username = "admin"');
    $stmt->execute();
    
    echo "Utilizador admin atualizado com is_admin = 1\n";
    
    // Verificar
    $stmt = $db->query('SELECT username, is_admin FROM utilizadores');
    while ($row = $stmt->fetch()) {
        echo "Username: {$row['username']}, Admin: " . ($row['is_admin'] ? 'Sim' : 'Não') . "\n";
    }
    
} catch (Throwable $e) {
    echo "Erro ao atualizar: " . $e->getMessage() . "\n";
    exit(1);
}
