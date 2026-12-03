<?php
session_start();

// Seul un administrateur connecté peut supprimer un compte
if (!isset($_SESSION["id"])) {
    header("Location: connexion.php");
    exit;
}

if ($_SESSION["role"] != "admin") {
    header("Location: espace.php");
    exit;
}

// La suppression doit venir du formulaire et contenir le bon jeton
if ($_SERVER["REQUEST_METHOD"] != "POST"
    || !isset($_POST["jeton"], $_SESSION["jeton_admin"])
    || !hash_equals($_SESSION["jeton_admin"], $_POST["jeton"])) {
    header("Location: utilisateurs.php");
    exit;
}

require "inc/bdd.php";

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

// Un administrateur ne peut pas supprimer son propre compte depuis cette page
if ($id && $id != $_SESSION["id"]) {
    $requete = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
    $requete->execute([$id]);
}

header("Location: utilisateurs.php");
exit;
