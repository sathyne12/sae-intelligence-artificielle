<?php
require_once 'db-config.php';

$conn = getDBConnection();

$tableName = $_GET['table'] ?? '';

if (empty($tableName)) {
    echo json_encode([
        'success' => false,
        'error' => 'Table name is required'
    ]);
    exit;
}

// Sécurité: vérifier que la table existe
$tables = $conn->query("SHOW TABLES LIKE '$tableName'");
if ($tables->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'error' => 'Table does not exist'
    ]);
    exit;
}

try {
    // Récupérer les colonnes
    $columnsResult = $conn->query("SHOW COLUMNS FROM `$tableName`");
    $columns = [];
    while ($col = $columnsResult->fetch_assoc()) {
        $columns[] = $col['Field'];
    }
    
    // Récupérer les données (limité à 1000 lignes pour la performance)
    $dataResult = $conn->query("SELECT * FROM `$tableName` LIMIT 1000");
    $rows = [];
    while ($row = $dataResult->fetch_assoc()) {
        $rows[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'columns' => $columns,
        'rows' => $rows,
        'total' => $rows ? count($rows) : 0
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

$conn->close();
?>
