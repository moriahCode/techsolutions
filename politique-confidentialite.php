<?php
include "inc/infos.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css?v=20261204-bleu-gris">
    <title>Politique de confidentialité - TechSolutions</title>
</head>
<body>

<?php include "inc/menu.php"; ?>

<div class="page-wrap">
    <div class="page-heading">
        <p class="hero-label">Protection des données</p>
        <h1>Politique de confidentialité</h1>
        <p class="hero-lead">Cette page explique quelles données sont utilisées dans l'espace salariés de TechSolutions et pourquoi.</p>
    </div>

    <div class="info-panel">
        <h2>Responsable du traitement</h2>
        <p>Dans le cadre de cette maquette, le responsable du traitement est l'entreprise <?php echo htmlspecialchars($entreprise); ?>, située à <?php echo htmlspecialchars($adresse); ?>.</p>

        <h2>Données utilisées</h2>
        <p>Lorsqu'un compte salarié est créé, les informations suivantes sont enregistrées : identifiant de connexion, prénom, nom, service, rôle et mot de passe sous forme hachée.</p>
        <p>Le mot de passe en clair n'est pas conservé dans la base de données. Il est vérifié à la connexion à l'aide de son empreinte.</p>

        <h2>Pourquoi ces données sont-elles utilisées ?</h2>
        <p>Elles servent uniquement à créer et gérer les comptes du personnel, vérifier l'identité lors de la connexion et donner accès aux pages autorisées selon le rôle du compte.</p>
        <p>La base juridique exacte et les durées de conservation devront être définies par l'entreprise dans le cadre d'un déploiement réel. Pour cette maquette, les comptes doivent être supprimés lorsqu'ils ne sont plus nécessaires.</p>

        <h2>Qui peut consulter les données ?</h2>
        <p>Les informations du compte sont accessibles à la personne concernée et aux administrateurs habilités pour la gestion des comptes. Elles ne doivent pas être rendues publiques.</p>

        <h2>Durée de conservation</h2>
        <p>Les données sont conservées pendant la durée d'utilisation du compte. Lorsqu'un compte n'est plus nécessaire, il doit être supprimé. Les éventuelles obligations légales de conservation devront être prises en compte dans une version réelle du service.</p>

        <h2>Vos droits</h2>
        <p>Vous pouvez demander l'accès à vos données, leur rectification ou leur suppression, ainsi que vous opposer à certains traitements lorsque les conditions légales le permettent.</p>
        <p>Depuis votre espace salarié, vous pouvez consulter et modifier les informations de votre profil. Pour demander la suppression de votre compte ou exercer un autre droit, contactez TechSolutions au <?php echo htmlspecialchars($telephone); ?> ou à l'adresse indiquée ci-dessus.</p>
        <p>Vous pouvez également adresser une réclamation à la <a href="https://www.cnil.fr/fr/plaintes" target="_blank" rel="noopener noreferrer">CNIL</a>.</p>

        <h2>Sécurité</h2>
        <p>L'accès à l'espace salarié nécessite une authentification. Les mots de passe sont hachés, les requêtes SQL utilisant des données saisies sont préparées et les pages privées vérifient les droits d'accès.</p>
    </div>
    <p class="small-note">Cette politique accompagne un projet pédagogique. Elle ne constitue pas, à elle seule, une garantie de conformité juridique au RGPD.</p>
</div>

<?php include "inc/pied.php"; ?>

</body>
</html>
