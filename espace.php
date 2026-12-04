<?php
session_start();

// Page réservée aux personnes connectées
if (!isset($_SESSION["id"])) {
    header("Location: connexion.php");
    exit;
}

include "inc/infos.php";
?>

<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechSolutions : mon espace</title>
    <link rel="stylesheet" href="css/style.css?v=20261204-bleu-gris">
  </head>
  <body>
    <?php include "inc/menu.php"; ?>

    <div class="page-wrap login-wrap">
      <div class="page-heading">
        <p class="hero-label">Espace personnel</p>
        <h1>Mon espace</h1>
        <p class="hero-lead">Bonjour <?php echo htmlspecialchars($_SESSION["prenom"] . " " . $_SESSION["nom"]); ?> !</p>
      </div>

      <div class="info-panel">
        <p><strong>Service :</strong> <?php echo htmlspecialchars($_SESSION["service"]); ?></p>
        <p><strong>Rôle :</strong> <?php echo htmlspecialchars($_SESSION["role"]); ?></p>
        <p><a class="button-link" href="modifier-profil.php">Consulter ou modifier mes informations</a></p>
        <p><a href="deconnexion.php">Se déconnecter</a></p>
        <?php if ($_SESSION["role"] == "admin") { ?>
          <p><a href="utilisateurs.php">Gérer les utilisateurs</a></p>
        <?php } ?>
      </div>
    </div>

    <?php include "inc/pied.php"; ?>
  </body>
</html>
