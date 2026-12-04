<?php
require_once 'db-config.php';

$conn = getDBConnection();

try {
    // Récupérer la liste des tables
    $result = $conn->query("SHOW TABLE STATUS");
    
    $tables = [];
    while ($row = $result->fetch_assoc()) {
        $tables[] = [
            'name' => $row['Name'],
            'rows' => intval($row['Rows']),
            'columns' => getColumnCount($conn, $row['Name']),
            'size' => formatBytes($row['Data_length'] + $row['Index_length']),
            'engine' => $row['Engine']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'tables' => $tables
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

$conn->close();

function getColumnCount($conn, $tableName) {
    $result = $conn->query("SHOW COLUMNS FROM `$tableName`");
    return $result->num_rows;
}

function formatBytes($bytes) {
    if ($bytes < 1024) return $bytes . ' B';
    if ($bytes < 1048576) return round($bytes / 1024, 2) . ' KB';
    return round($bytes / 1048576, 2) . ' MB';
}
?>
