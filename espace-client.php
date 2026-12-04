<?php
session_start();

if (!isset($_SESSION["client_id"])) {
    header("Location: connexion-client.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css?v=20261204-bleu-gris">
    <title>Mon espace client - TechSolutions</title>
</head>
<body>
<?php include "inc/menu.php"; ?>
<div class="page-wrap login-wrap">
    <div class="page-heading">
        <p class="hero-label">Espace client</p>
        <h1>Bonjour <?php echo htmlspecialchars($_SESSION["client_prenom"]); ?> !</h1>
        <p class="hero-lead">Bienvenue dans votre espace personnel TechSolutions.</p>
    </div>
    <div class="info-panel">
        <h2>Mes informations personnelles</h2>
        <p>Consultez ou mettez à jour les informations associées à votre compte.</p>
        <p><a class="button-link" href="profil-client.php">Modifier mes informations</a></p>
        <p><a href="deconnexion-client.php">Me déconnecter</a></p>
    </div>
</div>
<?php include "inc/pied.php"; ?>
</body>
</html>
