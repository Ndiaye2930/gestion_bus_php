<?php
include('../config/database.php');

if (isset($_GET['id'])) {
    $id_arret = $_GET['id'];

    // Supprimer les associations dans la table ligne_arrets
    mysqli_query($conn, "DELETE FROM ligne_arrets WHERE id_arret = $id_arret");

    // Supprimer l'arrêt
    mysqli_query($conn, "DELETE FROM arrets WHERE id = $id_arret");

    // Redirection vers la liste des arrêts
    header("Location: index.php?action=arrets_liste");
    exit();
}
?>
