<?php
session_start();
require "inc/bdd.php";

// Le formulaire de connexion doit être envoyé en POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: connexion.php");
    exit;
}

// Récupérer les informations saisies
$identifiant = trim($_POST["identifiant"] ?? "");
$motdepasse = $_POST["motdepasse"] ?? "";

// Rechercher le compte correspondant à l'identifiant
$requete = $pdo->prepare("SELECT * FROM utilisateurs WHERE identifiant = ?");
$requete->execute([$identifiant]);
$utilisateur = $requete->fetch();

// Vérifier le mot de passe à partir de son empreinte
if ($utilisateur && password_verify($motdepasse, $utilisateur["mot_de_passe"])) {
    // Renouveler l'identifiant de session après la connexion
    session_regenerate_id(true);

    $_SESSION["id"] = $utilisateur["id"];
    $_SESSION["identifiant"] = $utilisateur["identifiant"];
    $_SESSION["prenom"] = $utilisateur["prenom"];
    $_SESSION["nom"] = $utilisateur["nom"];
    $_SESSION["service"] = $utilisateur["service"];
    $_SESSION["role"] = $utilisateur["role"];

    header("Location: espace.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - TechSolutions</title>
    <link rel="stylesheet" href="css/style.css?v=20261203-rgpd">
</head>
<body>
    <?php include "inc/menu.php"; ?>
    <div class="page-wrap login-wrap">
        <h1>Espace salariés</h1>
        <p class="erreur">Identifiant ou mot de passe incorrect.</p>
        <p><a href="connexion.php">Réessayer</a></p>
    </div>
    <?php include "inc/pied.php"; ?>
</body>
</html>
