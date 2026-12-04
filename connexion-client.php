<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css?v=20261204-bleu-gris">
    <title>Connexion client - TechSolutions</title>
</head>
<body>
<?php include "inc/menu.php"; ?>
<div class="page-wrap login-wrap">
    <div class="page-heading">
        <p class="hero-label">Espace client</p>
        <h1>Se connecter</h1>
        <p class="hero-lead">Accédez à votre espace personnel.</p>
    </div>
    <?php if (isset($_GET["erreur"])) { ?>
        <p class="erreur">Adresse email ou mot de passe incorrect.</p>
    <?php } ?>
    <form class="formulaire login-form" action="verifier-client.php" method="post">
        <p><label for="email">Adresse email</label><input type="email" id="email" name="email" required></p>
        <p><label for="motdepasse">Mot de passe</label><input type="password" id="motdepasse" name="motdepasse" required></p>
        <p><button type="submit">Se connecter</button></p>
    </form>
    <p>Vous n'avez pas encore de compte ? <a href="inscription-client.php">Créer un compte</a></p>
</div>
<?php include "inc/pied.php"; ?>
</body>
</html>
