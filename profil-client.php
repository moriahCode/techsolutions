<?php
session_start();

if (!isset($_SESSION["client_id"])) {
    header("Location: connexion-client.php");
    exit;
}

require "inc/bdd.php";

$message = "";
$erreur = "";

if (empty($_SESSION["jeton_client"])) {
    $_SESSION["jeton_client"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST["jeton"]) || !hash_equals($_SESSION["jeton_client"], $_POST["jeton"])) {
        $erreur = "La demande n'a pas pu être vérifiée. Rechargez la page et recommencez.";
    } else {
    $prenom = trim($_POST["prenom"] ?? "");
    $nom = trim($_POST["nom"] ?? "");
    $email = strtolower(trim($_POST["email"] ?? ""));
    $telephone = trim($_POST["telephone"] ?? "");

    if ($prenom == "" || $nom == "" || $email == "") {
        $erreur = "Le prénom, le nom et l'adresse email sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Veuillez saisir une adresse email valide.";
    } else {
        $requete = $pdo->prepare("SELECT id FROM clients WHERE email = ? AND id != ?");
        $requete->execute([$email, $_SESSION["client_id"]]);
        $existant = $requete->fetch();

        if ($existant) {
            $erreur = "Cette adresse email est déjà utilisée par un autre compte.";
        } else {
            $requete = $pdo->prepare("UPDATE clients SET prenom = ?, nom = ?, email = ?, telephone = ? WHERE id = ?");
            $requete->execute([$prenom, $nom, $email, $telephone, $_SESSION["client_id"]]);

            $_SESSION["client_prenom"] = $prenom;
            $_SESSION["client_nom"] = $nom;
            $message = "Vos informations ont été mises à jour.";
            $_SESSION["jeton_client"] = bin2hex(random_bytes(32));
        }
    }
    }
}

$requete = $pdo->prepare("SELECT prenom, nom, email, telephone FROM clients WHERE id = ?");
$requete->execute([$_SESSION["client_id"]]);
$client = $requete->fetch();

if (!$client) {
    session_destroy();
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
    <title>Mes informations - TechSolutions</title>
</head>
<body>
<?php include "inc/menu.php"; ?>
<div class="page-wrap login-wrap">
    <div class="page-heading">
        <p class="hero-label">Espace client</p>
        <h1>Mes informations personnelles</h1>
        <p class="hero-lead">Vous pouvez consulter et corriger les informations de votre compte.</p>
    </div>
    <?php if ($message != "") { ?><p class="accent"><?php echo htmlspecialchars($message); ?></p><?php } ?>
    <?php if ($erreur != "") { ?><p class="erreur"><?php echo htmlspecialchars($erreur); ?></p><?php } ?>

    <form class="formulaire login-form" method="post" action="profil-client.php">\n        <input type="hidden" name="jeton" value="<?php echo htmlspecialchars($_SESSION["jeton_client"]); ?>">
        <p><label for="prenom">Prénom</label><input type="text" id="prenom" name="prenom" maxlength="50" value="<?php echo htmlspecialchars($client["prenom"]); ?>" required></p>
        <p><label for="nom">Nom</label><input type="text" id="nom" name="nom" maxlength="50" value="<?php echo htmlspecialchars($client["nom"]); ?>" required></p>
        <p><label for="email">Adresse email</label><input type="email" id="email" name="email" maxlength="150" value="<?php echo htmlspecialchars($client["email"]); ?>" required></p>
        <p><label for="telephone">Téléphone</label><input type="tel" id="telephone" name="telephone" maxlength="20" value="<?php echo htmlspecialchars($client["telephone"] ?? ""); ?>"></p>
        <p><button type="submit">Enregistrer les modifications</button></p>
    </form>
    <p><a href="espace-client.php">Retour à mon espace</a></p>
</div>
<?php include "inc/pied.php"; ?>
</body>
</html>
