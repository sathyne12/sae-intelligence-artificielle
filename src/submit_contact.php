<?php
require_once __DIR__ . "/admin/config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = $_POST["nom"] ?? "";
    $email = $_POST["email"] ?? "";
    $message = $_POST["message"] ?? "";

    $stmt = $pdo->prepare("INSERT INTO messages (nom, email, message, date_envoi) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$nom, $email, $message]);

    header("Location: contact.html?success=1");
    exit;
}
