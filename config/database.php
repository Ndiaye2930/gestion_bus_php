<?php
// Configuration de la base de données
$serveur = "localhost";
$user = "root";
$pwd = "";
$dbname = "gestion_bus";

// Connexion à la base de données
$conn = mysqli_connect($serveur, $user, $pwd, $dbname);

// Vérification de la connexion
if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}


?>
