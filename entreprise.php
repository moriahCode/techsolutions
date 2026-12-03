<?php
include "inc/infos.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css?v=20261203-rgpd">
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
        <p>TechSolutions accompagne les petites entreprises de Brive-la-Gaillarde depuis <?php echo htmlspecialchars((string) $creation); ?>.</p>
        <p>Depuis <?php echo htmlspecialchars((string) (date("Y") - $creation)); ?> ans, nous proposons des services de maintenance, d'installation et d'assistance informatique.</p>
        <p>Notre équipe réunit des compétences complémentaires pour accompagner les professionnels dans leurs projets informatiques.</p>
    </div>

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
