<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: connexion.php");
    exit;
}

if ($_SESSION["role"] != "admin") {
    header("Location: espace.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: utilisateurs.php");
    exit;
}

require "inc/bdd.php";

$id = (int) ($_POST["id"] ?? 0);

if ($id > 0 && $id != $_SESSION["id"]) {
    $requete = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
    $requete->execute([$id]);
}

header("Location: utilisateurs.php");
exit;
