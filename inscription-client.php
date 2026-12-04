<?php
session_start();
require "inc/bdd.php";

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $prenom = trim($_POST["prenom"] ?? "");
    $nom = trim($_POST["nom"] ?? "");
    $email = strtolower(trim($_POST["email"] ?? ""));
    $telephone = trim($_POST["telephone"] ?? "");
    $motdepasse = $_POST["motdepasse"] ?? "";
    $confirmation = $_POST["confirmation"] ?? "";

    if ($prenom == "" || $nom == "" || $email == "" || $motdepasse == "" || $confirmation == "") {
        $erreur = "Veuillez remplir tous les champs obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Veuillez saisir une adresse email valide.";
    } elseif ($motdepasse != $confirmation) {
        $erreur = "Les deux mots de passe ne correspondent pas.";
    } elseif (strlen($motdepasse) < 8) {
        $erreur = "Le mot de passe doit contenir au moins 8 caractères.";
    } else {
        $requete = $pdo->prepare("SELECT id FROM clients WHERE email = ?");
        $requete->execute([$email]);
        $existant = $requete->fetch();

        if ($existant) {
            $erreur = "Un compte existe déjà avec cette adresse email.";
        } else {
            $empreinte = password_hash($motdepasse, PASSWORD_DEFAULT);
            $requete = $pdo->prepare("INSERT INTO clients (email, mot_de_passe, prenom, nom, telephone) VALUES (?, ?, ?, ?, ?)");
            $requete->execute([$email, $empreinte, $prenom, $nom, $telephone]);

            session_regenerate_id(true);
            $_SESSION["client_id"] = $pdo->lastInsertId();
            $_SESSION["client_prenom"] = $prenom;
            $_SESSION["client_nom"] = $nom;

            header("Location: espace-client.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css?v=20261204-bleu-gris">
    <title>Créer un compte - TechSolutions</title>
</head>
<body>
<?php include "inc/menu.php"; ?>
<div class="page-wrap login-wrap">
    <div class="page-heading">
        <p class="hero-label">Espace client</p>
        <h1>Créer un compte</h1>
        <p class="hero-lead">Créez votre compte pour retrouver et mettre à jour vos informations personnelles.</p>
    </div>

    <?php if ($erreur != "") { ?>
        <p class="erreur"><?php echo htmlspecialchars($erreur); ?></p>
    <?php } ?>

    <form class="formulaire login-form" method="post" action="inscription-client.php">
        <p><label for="prenom">Prénom *</label><input type="text" id="prenom" name="prenom" maxlength="50" required></p>
        <p><label for="nom">Nom *</label><input type="text" id="nom" name="nom" maxlength="50" required></p>
        <p><label for="email">Adresse email *</label><input type="email" id="email" name="email" maxlength="150" required></p>
        <p><label for="telephone">Téléphone</label><input type="tel" id="telephone" name="telephone" maxlength="20"></p>
        <p><label for="motdepasse">Mot de passe * (8 caractères minimum)</label><input type="password" id="motdepasse" name="motdepasse" minlength="8" required></p>
        <p><label for="confirmation">Confirmer le mot de passe *</label><input type="password" id="confirmation" name="confirmation" minlength="8" required></p>
        <p><button type="submit">Créer mon compte</button></p>
    </form>
    <p>Vous avez déjà un compte ? <a href="connexion-client.php">Se connecter</a></p>
</div>
<?php include "inc/pied.php"; ?>
</body>
</html>
