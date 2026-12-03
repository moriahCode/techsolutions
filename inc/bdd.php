<?php

// Connexion à la base de données techsolutions
// XAMPP : utilisateur root, mot de passe vide (configuration locale de développement)
$pdo = new PDO(
    "mysql:host=localhost;dbname=techsolutions;charset=utf8mb4",
    "root",
    ""
);

// Afficher les résultats sous forme de tableau associatif
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

// Signaler les erreurs SQL sous forme d'exceptions
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
