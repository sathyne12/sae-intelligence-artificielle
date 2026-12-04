<?php
require_once 'db-config.php';

$conn = getDBConnection();

// Récupérer les données JSON
$input = json_decode(file_get_contents('php://input'), true);
$tableName = $input['table'] ?? '';
$primaryKey = $input['primaryKey'] ?? 'id';
$primaryValue = $input['primaryValue'] ?? '';

if (empty($tableName) || empty($primaryValue)) {
    echo json_encode([
        'success' => false,
        'error' => 'Invalid data'
    ]);
    exit;
}

try {
    $stmt = $conn->prepare("DELETE FROM `$tableName` WHERE `$primaryKey` = ?");
    $stmt->bind_param('s', $primaryValue);
    $stmt->execute();
    
    echo json_encode([
        'success' => true,
        'message' => 'Row deleted successfully'
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

$conn->close();
?>
