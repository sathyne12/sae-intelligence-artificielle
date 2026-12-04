<?php
require_once 'config.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

/* Récupération des inscriptions */
$inscriptions = $conn->query(
    "SELECT id, nom, prenom, email, entreprise, fonction, sujet, date_inscription
     FROM inscriptions
     ORDER BY date_inscription DESC"
);

/* Récupération des messages */
$messages = $conn->query(
    "SELECT id, nom, prenom, email, sujet, date_envoi, lu
     FROM messages
     ORDER BY date_envoi DESC"
);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 40px; }
        th, td { border: 1px solid #ccc; padding: 8px; }
        th { background: #f4f4f4; }
        h2 { margin-top: 40px; }
        a { text-decoration: none; color: #0066cc; }
    </style>
</head>
<body>

<h1>Interface administrateur</h1>
<p><a href="logout.php">Déconnexion</a></p>

<h2>Inscriptions</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Email</th>
        <th>Entreprise</th>
        <th>Fonction</th>
        <th>Sujet</th>
        <th>Date</th>
    </tr>
    <?php while ($row = $inscriptions->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['nom']) ?></td>
            <td><?= htmlspecialchars($row['prenom']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['entreprise']) ?></td>
            <td><?= htmlspecialchars($row['fonction']) ?></td>
            <td><?= htmlspecialchars($row['sujet']) ?></td>
            <td><?= $row['date_inscription'] ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<h2>Messages de contact</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Email</th>
        <th>Sujet</th>
        <th>Date</th>
        <th>Lu</th>
    </tr>
    <?php while ($row = $messages->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['nom']) ?></td>
            <td><?= htmlspecialchars($row['prenom']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['sujet']) ?></td>
            <td><?= $row['date_envoi'] ?></td>
            <td><?= $row['lu'] ? 'Oui' : 'Non' ?></td>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>