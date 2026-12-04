<?php
header('Content-Type: application/json');
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et sécurisation des données
    $nom = sanitizeInput($_POST['nom'] ?? '');
    $prenom = sanitizeInput($_POST['prenom'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $sujet = sanitizeInput($_POST['sujet'] ?? '');
    $message = sanitizeInput($_POST['message'] ?? '');
    
    // Validation
    $errors = [];
    
    if (empty($nom)) $errors[] = "Le nom est requis";
    if (empty($prenom)) $errors[] = "Le prénom est requis";
    if (empty($email) || !validateEmail($email)) $errors[] = "Email invalide";
    if (empty($sujet)) $errors[] = "Le sujet est requis";
    if (empty($message)) $errors[] = "Le message est requis";
    
    if (!empty($errors)) {
        echo json_encode([
            'success' => false,
            'message' => implode(', ', $errors)
        ]);
        exit;
    }
    
    // Insertion dans la base de données
    try {
        $pdo = getDbConnection();
        
        if (!$pdo) {
            throw new Exception("Erreur de connexion à la base de données");
        }
        
        $stmt = $pdo->prepare("
            INSERT INTO messages 
            (nom, prenom, email, sujet, message, date_envoi) 
            VALUES 
            (:nom, :prenom, :email, :sujet, :message, NOW())
        ");
        
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':sujet' => $sujet,
            ':message' => $message
        ]);
        
        // Envoi d'un email à l'admin (optionnel)
        // mail(MAIL_ADMIN, "Nouveau message de contact", "...");
        
        echo json_encode([
            'success' => true,
            'message' => 'Message envoyé avec succès'
        ]);
        
    } catch(Exception $e) {
        error_log("Erreur contact: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'Une erreur est survenue lors de l\'envoi'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Méthode non autorisée'
    ]);
}
?>
