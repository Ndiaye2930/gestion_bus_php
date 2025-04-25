<?php
require_once('../config/database.php');

// Vérifier si un ID est fourni
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Erreur : ID non fourni.");
}

$id = $_GET['id']; // On garde l'ID tel quel

// Vérifier si le bus existe avant de supprimer
$checkQuery = "SELECT id FROM bus WHERE id = '$id'";
$checkResult = mysqli_query($conn, $checkQuery);

if (mysqli_num_rows($checkResult) > 0) {
    // Supprimer le bus
    $query = "DELETE FROM bus WHERE id = '$id'";
    if (mysqli_query($conn, $query)) {
        header('Location: index.php?action=bus_liste');
        exit();
    } else {
        echo "Erreur lors de la suppression : " . mysqli_error($conn);
    }
} else {
    echo "Erreur : Bus introuvable.";
}
?>
