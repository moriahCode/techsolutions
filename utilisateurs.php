<?php
session_start();

// Page réservée aux administrateurs connectés
if (!isset($_SESSION["id"])) {
    header("Location: connexion.php");
    exit;
}

if ($_SESSION["role"] != "admin") {
    header("Location: espace.php");
    exit;
}

if (empty($_SESSION["jeton_admin"])) {
    $_SESSION["jeton_admin"] = bin2hex(random_bytes(32));
}

require "inc/bdd.php";

$requete = $pdo->query("SELECT id, prenom, nom, service, role FROM utilisateurs ORDER BY nom");
$utilisateurs = $requete->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechSolutions : gestion des utilisateurs</title>
    <link rel="stylesheet" href="css/style.css?v=20261203-rgpd">
</head>
<body>

    <?php include "inc/menu.php"; ?>

    <div class="page-wrap">
        <h1>Gestion des utilisateurs</h1>
        <h2>Les comptes du personnel</h2>
        <p>Nombre de comptes : <?php echo count($utilisateurs); ?></p>
        <p><a class="button-link" href="ajouter.php">Ajouter un compte</a></p>

        <div class="table-wrap">
            <table class="site-table">
                <tr>
                    <th>Prénom</th>
                    <th>Nom</th>
                    <th>Service</th>
                    <th>Rôle</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($utilisateurs as $u) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($u["prenom"]); ?></td>
                    <td><?php echo htmlspecialchars($u["nom"]); ?></td>
                    <td><?php echo htmlspecialchars($u["service"]); ?></td>
                    <td><?php echo htmlspecialchars($u["role"]); ?></td>
                    <td>
                        <?php if ($u["id"] != $_SESSION["id"]) { ?>
                        <form action="supprimer.php" method="post">
                            <input type="hidden" name="id" value="<?php echo (int) $u["id"]; ?>">
                            <input type="hidden" name="jeton" value="<?php echo htmlspecialchars($_SESSION["jeton_admin"]); ?>">
                            <button type="submit" class="bouton-supprimer">Supprimer</button>
                        </form>
                        <?php } else { ?>
                            Compte connecté
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>

        <p><a href="espace.php">Retour à mon espace</a></p>
    </div>

    <?php include "inc/pied.php"; ?>

</body>
</html>
