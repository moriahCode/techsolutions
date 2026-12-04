<?php
session_start();

// Seules les personnes connectées peuvent consulter et modifier leur profil
if (!isset($_SESSION["id"])) {
    header("Location: connexion.php");
    exit;
}

require "inc/bdd.php";

if (empty($_SESSION["jeton"])) {
    $_SESSION["jeton"] = bin2hex(random_bytes(32));
}

$message = "";
$erreur = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST["jeton"]) || !hash_equals($_SESSION["jeton"], $_POST["jeton"])) {
        $erreur = "La demande n'a pas pu être vérifiée. Rechargez la page et recommencez.";
    } else {
        $prenom = trim($_POST["prenom"] ?? "");
        $nom = trim($_POST["nom"] ?? "");
        $service = trim($_POST["service"] ?? "");
        $identifiant = trim($_POST["identifiant"] ?? "");

        if ($prenom == "" || $nom == "" || $service == "" || $identifiant == "") {
            $erreur = "Tous les champs sont obligatoires.";
        } elseif (strlen($identifiant) > 30 || strlen($prenom) > 50 || strlen($nom) > 50 || strlen($service) > 50) {
            $erreur = "Un des champs dépasse la longueur autorisée.";
        } else {
            $requete = $pdo->prepare("SELECT id FROM utilisateurs WHERE identifiant = ? AND id != ?");
            $requete->execute([$identifiant, $_SESSION["id"]]);
            $identifiantExistant = $requete->fetch();

            if ($identifiantExistant) {
                $erreur = "Cet identifiant est déjà utilisé.";
            } else {
                $requete = $pdo->prepare("UPDATE utilisateurs SET identifiant = ?, prenom = ?, nom = ?, service = ? WHERE id = ?");
                $requete->execute([$identifiant, $prenom, $nom, $service, $_SESSION["id"]]);

                $_SESSION["identifiant"] = $identifiant;
                $_SESSION["prenom"] = $prenom;
                $_SESSION["nom"] = $nom;
                $_SESSION["service"] = $service;

                $message = "Vos informations ont été mises à jour.";
                $_SESSION["jeton"] = bin2hex(random_bytes(32));
            }
        }
    }
}

$requete = $pdo->prepare("SELECT identifiant, prenom, nom, service FROM utilisateurs WHERE id = ?");
$requete->execute([$_SESSION["id"]]);
$utilisateur = $requete->fetch();

if (!$utilisateur) {
    session_destroy();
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
    <link rel="stylesheet" href="css/style.css?v=20261204-bleu-gris">
    <title>Mon profil - TechSolutions</title>
</head>
<body>

<?php include "inc/menu.php"; ?>

<div class="page-wrap login-wrap">
    <div class="page-heading">
        <p class="hero-label">Données personnelles</p>
        <h1>Mon profil</h1>
        <p class="hero-lead">Consultez et corrigez les informations associées à votre compte.</p>
    </div>

    <?php if ($message != "") { ?>
        <p class="accent"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>
    <?php if ($erreur != "") { ?>
        <p class="erreur"><?php echo htmlspecialchars($erreur); ?></p>
    <?php } ?>

    <form class="formulaire login-form" method="post" action="modifier-profil.php">
        <input type="hidden" name="jeton" value="<?php echo htmlspecialchars($_SESSION["jeton"]); ?>">
        <p>
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" maxlength="50" value="<?php echo htmlspecialchars($utilisateur["prenom"]); ?>" required>
        </p>
        <p>
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" maxlength="50" value="<?php echo htmlspecialchars($utilisateur["nom"]); ?>" required>
        </p>
        <p>
            <label for="service">Service</label>
            <input type="text" id="service" name="service" maxlength="50" value="<?php echo htmlspecialchars($utilisateur["service"]); ?>" required>
        </p>
        <p>
            <label for="identifiant">Identifiant de connexion</label>
            <input type="text" id="identifiant" name="identifiant" maxlength="30" value="<?php echo htmlspecialchars($utilisateur["identifiant"]); ?>" required>
        </p>
        <p><button type="submit">Enregistrer les modifications</button></p>
    </form>

    <p class="small-note">Pour demander la suppression de votre compte, contactez l'entreprise via la page Contact. Le mot de passe n'est jamais affiché dans cette page.</p>
    <p><a href="espace.php">Retour à mon espace</a></p>
</div>

<?php include "inc/pied.php"; ?>

</body>
</html>
