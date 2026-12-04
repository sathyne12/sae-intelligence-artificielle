<?php
require_once 'db-config.php';

$conn = getDBConnection();

try {
    $backupDir = __DIR__ . '/../../backups/';
    
    // Créer le dossier backups s'il n'existe pas
    if (!file_exists($backupDir)) {
        mkdir($backupDir, 0755, true);
    }
    
    $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
    $filepath = $backupDir . $filename;
    
    // Récupérer toutes les tables
    $result = $conn->query("SHOW TABLES");
    $tables = [];
    while ($row = $result->fetch_array()) {
        $tables[] = $row[0];
    }
    
    // Générer le backup SQL
    $sql = "-- Backup MySQL créé le " . date('Y-m-d H:i:s') . "\n";
    $sql .= "-- Base de données: " . DB_NAME . "\n\n";
    
    foreach ($tables as $table) {
        // Structure de la table
        $createTable = $conn->query("SHOW CREATE TABLE `$table`");
        $row = $createTable->fetch_assoc();
        $sql .= "DROP TABLE IF EXISTS `$table`;\n";
        $sql .= $row['Create Table'] . ";\n\n";
        
        // Données de la table
        $rows = $conn->query("SELECT * FROM `$table`");
        if ($rows->num_rows > 0) {
            while ($row = $rows->fetch_assoc()) {
                $values = array_map(function($val) use ($conn) {
                    return $val === null ? 'NULL' : "'" . $conn->real_escape_string($val) . "'";
                }, array_values($row));
                
                $sql .= "INSERT INTO `$table` VALUES (" . implode(', ', $values) . ");\n";
            }
            $sql .= "\n";
        }
    }
    
    // Sauvegarder le fichier
    file_put_contents($filepath, $sql);
    
    echo json_encode([
        'success' => true,
        'filename' => $filename,
        'size' => filesize($filepath),
        'path' => $filepath
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

$conn->close();
?>
