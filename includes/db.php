<?php
/**
 * DEAPC - Guião W2
 *
 * Ligação reutilizável à base de dados MySQL/XAMPP.
 */

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/**
 * Configurações da base de dados MySQL.
 */
function getDatabaseConfig(): array
{
    return [
        'host' => 'localhost',
        'dbname' => 'eventos_db',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4'
    ];
}

/**
 * Abre a ligação MySQL usando PDO.
 */
function openDatabase(): PDO
{
    $config = getDatabaseConfig();
    
    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        $config['host'],
        $config['dbname'],
        $config['charset']
    );
    
    $pdo = new PDO($dsn, $config['username'], $config['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    return $pdo;
}
