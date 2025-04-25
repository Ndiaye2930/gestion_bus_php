<?php
// stations/delete.php
include('../config/database.php');

// Vérifier si un id est passé
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Supprimer la station
    $query = "DELETE FROM stations WHERE id = $id";
    mysqli_query($conn, $query);
}

header('Location: index.php?action=stations_liste');
?>

