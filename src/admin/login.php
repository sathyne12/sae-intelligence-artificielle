<?php include 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'];
    $p = $_POST['password'];
    if ($u === 'admin' && $p === 'admin123') {
        $_SESSION['admin'] = true;
        header("Location: dashboard.php");
        exit;
    }
    $error = "Identifiants incorrects";
}
?>
<!DOCTYPE html>
<html><body>
<h2>Connexion admin</h2>
<form method="post">
<input name="username" placeholder="Utilisateur"><br>
<input name="password" type="password" placeholder="Mot de passe"><br>
<button>Connexion</button>
</form>
<?= $error ?? "" ?>
</body></html>