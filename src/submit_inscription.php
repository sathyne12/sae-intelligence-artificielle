<?php
require_once __DIR__ . "/admin/config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("INSERT INTO inscriptions 
    (nom, prenom, email, entreprise, fonction, sujet, autre_sujet, accord_contact, rgpd, date_inscription)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

    $stmt->execute([
        $_POST["nom"] ?? "",
        $_POST["prenom"] ?? "",
        $_POST["email"] ?? "",
        $_POST["entreprise"] ?? "",
        $_POST["fonction"] ?? "",
        $_POST["sujet"] ?? "",
        $_POST["autre_sujet"] ?? "",
        isset($_POST["accord_contact"]) ? 1 : 0,
        isset($_POST["rgpd"]) ? 1 : 0
    ]);

    header("Location: inscription.html?success=1");
    exit;
}
