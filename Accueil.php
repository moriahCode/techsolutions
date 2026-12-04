

<?php
include "inc/infos.php";
require "inc/bdd.php";

$requete = $pdo->query("SELECT prenom, nom, service FROM utilisateurs ORDER BY nom");
$equipe = $requete->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css?v=20261204-bleu-gris">
    <title>Accueil - TechSolutions</title>
</head>
<body>

<?php include"inc/menu.php";?>
    <h1>Des solutions simples, une informatique fiable.</h1>
    <p class="accent">Votre informatique entre de bonnes mains.</p>
    <p>TechSolutions accompagne les petites entreprises de Brive-la-Gaillarde dans la gestion de leur informatique.</p>

    <h2>Ce que nous faisons</h2>
    <p>Nous vous aidons à installer, entretenir et dépanner votre matériel informatique.</p>
    <ul>
        <li>Installation et configuration des ordinateurs</li>
        <li>Maintenance et dépannage</li>
        <li>Sauvegarde et assistance informatique</li>
    </ul>
    <?php include "inc/pied.php"; ?>
</body>
</html>
