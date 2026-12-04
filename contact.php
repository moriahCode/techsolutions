<?php
include "inc/infos.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css?v=20261204-bleu-gris">
    <title>Contact - TechSolutions</title>
</head>
<body>

<?php include "inc/menu.php"; ?>

<div class="page-wrap">
    <div class="page-heading">
        <p class="hero-label">Parlons de votre projet</p>
        <h1>Contactez-nous</h1>
        <p class="hero-lead">Une question ou un besoin informatique ? Notre équipe est à votre écoute.</p>
    </div>

    <div class="contact-grid">
        <div class="info-panel">
            <h2>Nos coordonnées</h2>
            <p><strong>Téléphone :</strong><br><?php echo $telephone; ?></p>
            <p><strong>Adresse :</strong><br><?php echo $adresse; ?></p>
        </div>

        <div class="info-panel">
            <h2>Nos horaires</h2>
            <p><strong>Du lundi au vendredi</strong><br>08h30 - 18h00</p>
            <p><strong>Samedi</strong><br>09h00 - 12h00</p>
            <p><strong>Dimanche</strong><br>Fermé</p>
        </div>
    </div>

    <div class="callout">
        <div>
            <h2>Besoin d'un renseignement ?</h2>
            <p>Appelez-nous pendant nos horaires d'ouverture.</p>
        </div>
        <a class="button-link" href="tel:0555000000">Appeler TechSolutions</a>
    </div>
</div>

<?php include "inc/pied.php"; ?>

</body>
</html>
