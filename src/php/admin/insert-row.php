<?php
require_once 'db-config.php';

$conn = getDBConnection();

// Récupérer les données JSON
$input = json_decode(file_get_contents('php://input'), true);
$tableName = $input['table'] ?? '';
$data = $input['data'] ?? [];

if (empty($tableName) || empty($data)) {
    echo json_encode([
        'success' => false,
        'error' => 'Invalid data'
    ]);
    exit;
}

try {
    // Construire la requête INSERT
    $columns = array_keys($data);
    $placeholders = array_fill(0, count($columns), '?');
    $types = str_repeat('s', count($columns));
    $values = array_values($data);
    
    $sql = "INSERT INTO `$tableName` (`" . implode('`, `', $columns) . "`) VALUES (" . implode(', ', $placeholders) . ")";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$values);
    $stmt->execute();
    
    echo json_encode([
        'success' => true,
        'message' => 'Row inserted successfully',
        'insertId' => $conn->insert_id
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

$conn->close();
?>
