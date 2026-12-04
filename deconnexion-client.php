<?php
session_start();

unset($_SESSION["client_id"]);
unset($_SESSION["client_prenom"]);
unset($_SESSION["client_nom"]);

header("Location: connexion-client.php");
exit;
