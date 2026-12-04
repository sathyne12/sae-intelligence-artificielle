<?php
header('Content-Type: application/json');
require_once __DIR__ . '/config.php';

// Connexion PDO
$pdo = getDbConnection();
if (!$pdo) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Impossible de se connecter à la base de données']);
    exit;
}

// POST uniquement
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

try {
    $nom            = trim($_POST['nom'] ?? '');
    $prenom         = trim($_POST['prenom'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $entreprise     = trim($_POST['entreprise'] ?? null);
    $fonction       = trim($_POST['fonction'] ?? null);
    $sujet          = trim($_POST['sujet'] ?? '');
    $autre_sujet    = trim($_POST['autre_sujet'] ?? null);
    $accord_contact = isset($_POST['accord_contact']) ? 1 : 0;
    $rgpd           = isset($_POST['rgpd']) ? 1 : 0;

    // Vérifications
    if ($nom === '') throw new Exception('Nom obligatoire');
    if ($prenom === '') throw new Exception('Prénom obligatoire');
    if ($email === '') throw new Exception('Email obligatoire');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new Exception('Email invalide');
    if ($sujet === '') throw new Exception('Sujet obligatoire');
    if ($rgpd !== 1) throw new Exception('RGPD obligatoire');

    // Insertion
    $stmt = $pdo->prepare("
        INSERT INTO inscriptions (
            nom, prenom, email, entreprise, fonction,
            sujet, autre_sujet, accord_contact, rgpd, date_inscription
        ) VALUES (
            :nom, :prenom, :email, :entreprise, :fonction,
            :sujet, :autre_sujet, :accord_contact, :rgpd, NOW()
        )
    ");

    $stmt->execute([
        'nom' => $nom,
        'prenom' => $prenom,
        'email' => $email,
        'entreprise' => $entreprise,
        'fonction' => $fonction,
        'sujet' => $sujet,
        'autre_sujet' => $autre_sujet,
        'accord_contact' => $accord_contact,
        'rgpd' => $rgpd
    ]);

    echo json_encode(['success' => true]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur base de données : ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}