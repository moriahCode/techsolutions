<?php
include "inc/infos.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css?v=20261204-bleu-gris">
    <title>Nos services - TechSolutions</title>
</head>
<body>

<?php include "inc/menu.php"; ?>

<div class="page-wrap">
    <div class="page-heading">
        <p class="hero-label">Nos compétences</p>
        <h1>Nos services</h1>
        <p class="hero-lead">Des solutions informatiques adaptées aux besoins de votre entreprise.</p>
    </div>

    <div class="service-grid">
        <div class="service-card">
            <h3>Maintenance et dépannage</h3>
            <p>Diagnostic, entretien et résolution des problèmes informatiques du quotidien.</p>
        </div>
        <div class="service-card">
            <h3>Réseaux et installation</h3>
            <p>Installation des postes de travail et mise en place de réseaux adaptés à votre activité.</p>
        </div>
        <div class="service-card">
            <h3>Sauvegarde des données</h3>
            <p>Conseils et solutions pour protéger les fichiers importants de votre entreprise.</p>
        </div>
    </div>

    <h2>Nos formules</h2>
    <p>Des tarifs indicatifs pour répondre à différents besoins.</p>

    <div class="table-wrap">
        <table class="site-table">
            <tr>
                <th>Formule</th>
                <th>Ce qui est compris</th>
                <th>Tarif HT</th>
                <th>Tarif TTC</th>
            </tr>
            <tr>
                <td>Essentiel</td>
                <td>Intervention à la demande</td>
                <td><?php echo $essentiel; ?> €</td>
                <td><?php echo $essentiel * (100 + $tva) / 100; ?> €</td>
            </tr>
            <tr>
                <td>Sérénité</td>
                <td>Accompagnement régulier</td>
                <td><?php echo $serenite; ?> €</td>
                <td><?php echo $serenite * (100 + $tva) / 100; ?> €</td>
            </tr>
            <tr>
                <td>Premium</td>
                <td>Accompagnement complet</td>
                <td><?php echo $premium; ?> €</td>
                <td><?php echo $premium * (100 + $tva) / 100; ?> €</td>
            </tr>
        </table>
    </div>
    <p class="small-note">TVA au taux de <?php echo $tva; ?> %. Tarifs indicatifs par heure.</p>

    <div class="callout">
        <div>
            <h2>Vous avez un besoin particulier ?</h2>
            <p>Contactez-nous pour échanger sur votre projet.</p>
        </div>
        <a class="button-link" href="contact.php">Nous contacter</a>
    </div>
</div>

<?php include "inc/pied.php"; ?>

</body>
</html>
