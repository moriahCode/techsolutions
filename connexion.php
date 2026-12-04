<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css?v=20261204-bleu-gris">
    <title>Connexion - TechSolutions</title>
</head>
<body>

<?php include "inc/menu.php"; ?>

<div class="page-wrap login-wrap">
    <div class="page-heading">
        <p class="hero-label">Accès réservé</p>
        <h1>Espace salariés</h1>
        <p class="hero-lead">Connectez-vous avec votre identifiant pour accéder à votre espace personnel.</p>
    </div>

    <form class="formulaire login-form" action="verifier.php" method="post">
        <p>
            <label for="identifiant">Identifiant</label>
            <input type="text" id="identifiant" name="identifiant" required>
        </p>
        <p>
            <label for="motdepasse">Mot de passe</label>
            <input type="password" id="motdepasse" name="motdepasse" required>
        </p>
        <p>
            <button type="submit">Se connecter</button>
        </p>
    </form>
</div>

<?php include "inc/pied.php"; ?>

</body>
</html>
