<?php
/**
 * DEAPC - Guião W2
 *
 * Helpers de autenticação (sessão).
 */

/**
 * Garante que existe um utilizador autenticado.
 * Caso contrário, redireciona para o login e termina.
 */
function requireLogin(): void
{
    if (!isset($_SESSION['utilizador_id'])) {
        header('Location: login.php');
        exit;
    }
}

