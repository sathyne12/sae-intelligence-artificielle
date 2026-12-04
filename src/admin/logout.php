<?php
declare(strict_types=1);

session_start();

/* Détruire uniquement si une session existe */
if (session_status() === PHP_SESSION_ACTIVE) {
    $_SESSION = [];
    session_destroy();
}

/* Redirection propre */
header('Location: login.php');
exit;
