<?php include 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $conn->query("INSERT INTO items (name) VALUES ('$name')");
    header("Location: dashboard.php");
}
?>
<form method="post">
<input name="name" placeholder="Nom">
<button>Ajouter</button>
</form>