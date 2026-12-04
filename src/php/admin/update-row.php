<?php
require_once 'db-config.php';

$conn = getDBConnection();

// Récupérer les données JSON
$input = json_decode(file_get_contents('php://input'), true);
$tableName = $input['table'] ?? '';
$data = $input['data'] ?? [];
$primaryKey = $input['primaryKey'] ?? 'id';
$primaryValue = $input['primaryValue'] ?? '';

if (empty($tableName) || empty($data)) {
    echo json_encode([
        'success' => false,
        'error' => 'Invalid data'
    ]);
    exit;
}

try {
    // Construire la requête UPDATE
    $setParts = [];
    $types = '';
    $values = [];
    
    foreach ($data as $column => $value) {
        if ($column !== $primaryKey) {
            $setParts[] = "`$column` = ?";
            $types .= 's';
            $values[] = $value;
        }
    }
    
    // Ajouter la valeur de la clé primaire
    $types .= 's';
    $values[] = $primaryValue;
    
    $sql = "UPDATE `$tableName` SET " . implode(', ', $setParts) . " WHERE `$primaryKey` = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$values);
    $stmt->execute();
    
    echo json_encode([
        'success' => true,
        'message' => 'Row updated successfully'
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

$conn->close();
?>
