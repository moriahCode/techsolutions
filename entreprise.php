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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css?v=20261203-pages">
    <title>L'entreprise - TechSolutions</title>
</head>
<body>

<?php include "inc/menu.php"; ?>

<div class="page-wrap">
    <div class="page-heading">
        <p class="hero-label">Qui sommes-nous ?</p>
        <h1>À propos de TechSolutions</h1>
        <p class="hero-lead">Une équipe locale, proche de ses clients et attentive à leurs besoins informatiques.</p>
    </div>

    <div class="info-panel">
        <h2>Notre entreprise</h2>
        <p>TechSolutions accompagne les petites entreprises de Brive-la-Gaillarde depuis <?php echo $creation; ?>.</p>
        <p>Depuis <?php echo date("Y") - $creation; ?> ans, nous proposons des services de maintenance, d'installation et d'assistance informatique.</p>
    </div>

    <h2>Notre équipe</h2>
    <p>Les membres de notre équipe et leurs domaines d'intervention :</p>
    <ul class="team-list">
        <?php foreach ($equipe as $salarie) { ?>
            <li>
                <strong><?php echo htmlspecialchars($salarie["prenom"] . " " . $salarie["nom"]); ?></strong>
                — <?php echo htmlspecialchars($salarie["service"]); ?>
            </li>
        <?php } ?>
    </ul>

    <div class="callout">
        <div>
            <h2>Travaillons ensemble</h2>
            <p>Notre équipe est disponible pour répondre à vos questions.</p>
        </div>
        <a class="button-link" href="contact.php">Nous contacter</a>
    </div>
</div>

<?php include "inc/pied.php"; ?>

</body>
</html>
