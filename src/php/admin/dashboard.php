<?php
require_once 'db-config.php';

$conn = getDBConnection();

try {
    // Récupérer les statistiques de la base de données
    
    // Nombre total de tables
    $result = $conn->query("SHOW TABLES");
    $totalTables = $result->num_rows;
    
    // Nombre total d'enregistrements
    $totalRecords = 0;
    $tablesData = [];
    
    while ($row = $result->fetch_array()) {
        $tableName = $row[0];
        $countResult = $conn->query("SELECT COUNT(*) as count FROM `$tableName`");
        $count = $countResult->fetch_assoc()['count'];
        $totalRecords += $count;
        $tablesData[$tableName] = $count;
    }
    
    // Taille de la base de données
    $sizeResult = $conn->query("
        SELECT 
            SUM(data_length + index_length) / 1024 / 1024 AS size_mb
        FROM information_schema.TABLES
        WHERE table_schema = '" . DB_NAME . "'
    ");
    $dbSize = round($sizeResult->fetch_assoc()['size_mb'], 2);
    
    // Dernier backup
    $backupDir = __DIR__ . '/../../backups/';
    $lastBackup = 'Jamais';
    if (file_exists($backupDir)) {
        $files = glob($backupDir . 'backup_*.sql');
        if (!empty($files)) {
            usort($files, function($a, $b) {
                return filemtime($b) - filemtime($a);
            });
            $lastBackup = date('d/m/Y H:i', filemtime($files[0]));
        }
    }
    
    // Activité récente (simulée pour l'exemple)
    $recentActivity = [
        [
            'description' => 'Nouvelle inscription reçue',
            'time' => 'Il y a 2 heures',
            'color' => '#1588F0',
            'icon' => '<svg width="20" height="20" fill="white" viewBox="0 0 20 20"><path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/></svg>'
        ],
        [
            'description' => 'Message de contact envoyé',
            'time' => 'Il y a 5 heures',
            'color' => '#5bc0de',
            'icon' => '<svg width="20" height="20" fill="white" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/></svg>'
        ],
        [
            'description' => 'Backup automatique créé',
            'time' => 'Hier à 23:00',
            'color' => '#f0ad4e',
            'icon' => '<svg width="20" height="20" fill="white" viewBox="0 0 20 20"><path d="M7 9a2 2 0 012-2h6a2 2 0 012 2v6a2 2 0 01-2 2H9a2 2 0 01-2-2V9z"/></svg>'
        ]
    ];
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'tables' => $totalTables,
            'records' => $totalRecords,
            'size' => $dbSize,
            'lastBackup' => $lastBackup
        ],
        'activity' => $recentActivity,
        'tablesData' => $tablesData
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

$conn->close();
?>
