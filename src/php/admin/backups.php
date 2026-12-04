<?php
require_once 'db-config.php';

try {
    $backupDir = __DIR__ . '/../../backups/';
    
    if (!file_exists($backupDir)) {
        echo json_encode([
            'success' => true,
            'backups' => []
        ]);
        exit;
    }
    
    $files = glob($backupDir . 'backup_*.sql');
    $backups = [];
    
    foreach ($files as $file) {
        $backups[] = [
            'filename' => basename($file),
            'size' => formatBytes(filesize($file)),
            'date' => date('Y-m-d H:i:s', filemtime($file)),
            'path' => $file
        ];
    }
    
    // Trier par date décroissante
    usort($backups, function($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']);
    });
    
    echo json_encode([
        'success' => true,
        'backups' => $backups
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

function formatBytes($bytes) {
    if ($bytes < 1024) return $bytes . ' B';
    if ($bytes < 1048576) return round($bytes / 1024, 2) . ' KB';
    return round($bytes / 1048576, 2) . ' MB';
}
?>
