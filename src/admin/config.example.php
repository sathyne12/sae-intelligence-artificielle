<?php
declare(strict_types=1);

session_start();

$host = "localhost";
$db   = "esprit-artificiel";
$user = "votre_utilisateur";
$pass = "votre_mot_de_passe";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");