<?php
require_once __DIR__ . '/config.php';

$pdo = getDbConnection();
if ($pdo) {
    echo "✅ Connexion réussie !";
} else {
    echo "❌ Impossible de se connecter à la base de données";
}
?>