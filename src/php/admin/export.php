<?php
require_once 'db-config.php';

$conn = getDBConnection();

// Récupérer les données JSON
$input = json_decode(file_get_contents('php://input'), true);
$tables = $input['tables'] ?? [];
$format = $input['format'] ?? 'sql';

if (empty($tables)) {
    echo json_encode([
        'success' => false,
        'error' => 'No tables selected'
    ]);
    exit;
}

try {
    $output = '';
    $filename = 'export_' . date('Y-m-d_H-i-s');
    
    if ($format === 'sql') {
        $output = generateSQL($conn, $tables);
        $filename .= '.sql';
        header('Content-Type: application/sql');
    } elseif ($format === 'csv') {
        $output = generateCSV($conn, $tables);
        $filename .= '.csv';
        header('Content-Type: text/csv');
    } elseif ($format === 'json') {
        $output = generateJSON($conn, $tables);
        $filename .= '.json';
        header('Content-Type: application/json');
    }
    
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . strlen($output));
    
    echo $output;
    
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

$conn->close();

function generateSQL($conn, $tables) {
    $output = "-- Export SQL généré le " . date('Y-m-d H:i:s') . "\n\n";
    
    foreach ($tables as $table) {
        // Structure de la table
        $result = $conn->query("SHOW CREATE TABLE `$table`");
        $row = $result->fetch_assoc();
        $output .= "-- Structure de la table `$table`\n";
        $output .= "DROP TABLE IF EXISTS `$table`;\n";
        $output .= $row['Create Table'] . ";\n\n";
        
        // Données de la table
        $result = $conn->query("SELECT * FROM `$table`");
        if ($result->num_rows > 0) {
            $output .= "-- Données de la table `$table`\n";
            
            while ($row = $result->fetch_assoc()) {
                $values = array_map(function($val) use ($conn) {
                    return $val === null ? 'NULL' : "'" . $conn->real_escape_string($val) . "'";
                }, array_values($row));
                
                $output .= "INSERT INTO `$table` VALUES (" . implode(', ', $values) . ");\n";
            }
            $output .= "\n";
        }
    }
    
    return $output;
}

function generateCSV($conn, $tables) {
    $output = '';
    
    foreach ($tables as $table) {
        $output .= "Table: $table\n";
        
        $result = $conn->query("SELECT * FROM `$table`");
        
        if ($result->num_rows > 0) {
            // En-têtes
            $firstRow = $result->fetch_assoc();
            $output .= implode(',', array_keys($firstRow)) . "\n";
            
            // Première ligne
            $output .= implode(',', array_map(function($val) {
                return '"' . str_replace('"', '""', $val ?? '') . '"';
            }, array_values($firstRow))) . "\n";
            
            // Autres lignes
            while ($row = $result->fetch_assoc()) {
                $output .= implode(',', array_map(function($val) {
                    return '"' . str_replace('"', '""', $val ?? '') . '"';
                }, array_values($row))) . "\n";
            }
        }
        
        $output .= "\n";
    }
    
    return $output;
}

function generateJSON($conn, $tables) {
    $data = [];
    
    foreach ($tables as $table) {
        $result = $conn->query("SELECT * FROM `$table`");
        $rows = [];
        
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        
        $data[$table] = $rows;
    }
    
    return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}
?>
