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

try {
    $result = $conn->query("SHOW COLUMNS FROM `$tableName`");
    $columns = [];
    
    while ($col = $result->fetch_assoc()) {
        $columns[] = $col['Field'];
    }
    
    echo json_encode([
        'success' => true,
        'columns' => $columns
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

$conn->close();
?>
