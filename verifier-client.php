<?php
session_start();
require "inc/bdd.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: connexion-client.php");
    exit;
}

$email = strtolower(trim($_POST["email"] ?? ""));
$motdepasse = $_POST["motdepasse"] ?? "";

$requete = $pdo->prepare("SELECT * FROM clients WHERE email = ?");
$requete->execute([$email]);
$client = $requete->fetch();

if ($client && password_verify($motdepasse, $client["mot_de_passe"])) {
    session_regenerate_id(true);
    $_SESSION["client_id"] = $client["id"];
    $_SESSION["client_prenom"] = $client["prenom"];
    $_SESSION["client_nom"] = $client["nom"];

    header("Location: espace-client.php");
    exit;
}

header("Location: connexion-client.php?erreur=1");
exit;
