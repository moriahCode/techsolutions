<?php
$page = basename($_SERVER["PHP_SELF"]);
?>
<nav class="site-nav">
    <a class="brand" href="index.php">
        <img src="images/logo-techsolutions.svg" alt="TechSolutions">
    </a>
    <ul class="menu">
        <li><a href="index.php" <?php if ($page == "index.php") echo 'class="actif"'; ?>>Accueil</a></li>
        <li><a href="services.php" <?php if ($page == "services.php") echo 'class="actif"'; ?>>Services</a></li>
        <li><a href="entreprise.php" <?php if ($page == "entreprise.php") echo 'class="actif"'; ?>>L'entreprise</a></li>
        <li><a href="contact.php" <?php if ($page == "contact.php") echo 'class="actif"'; ?>>Contact</a></li>
        <li><a class="nav-account" href="connexion.php">Espace salariés</a></li>
    </ul>
</nav>
