<?php
require_once 'db-config.php';

$conn = getDBConnection();

// Récupérer les données JSON
$input = json_decode(file_get_contents('php://input'), true);
$query = $input['query'] ?? '';

if (empty($query)) {
    echo json_encode([
        'success' => false,
        'error' => 'Query is required'
    ]);
    exit;
}

// Sécurité: bloquer les requêtes dangereuses
$dangerousKeywords = ['DROP', 'TRUNCATE', 'DELETE', 'UPDATE', 'INSERT', 'ALTER', 'CREATE'];
$queryUpper = strtoupper(trim($query));

foreach ($dangerousKeywords as $keyword) {
    if (strpos($queryUpper, $keyword) === 0) {
        echo json_encode([
            'success' => false,
            'error' => 'Cette requête n\'est pas autorisée pour des raisons de sécurité. Seules les requêtes SELECT sont autorisées.'
        ]);
        exit;
    }
}

try {
    $result = $conn->query($query);
    
    if ($result === true) {
        echo json_encode([
            'success' => true,
            'message' => 'Query executed successfully',
            'results' => []
        ]);
    } elseif ($result) {
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        
        echo json_encode([
            'success' => true,
            'results' => $rows,
            'count' => count($rows)
        ]);
    } else {
        throw new Exception($conn->error);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

$conn->close();
?>
