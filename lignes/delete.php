<?php
// lignes/delete.php
include('../config/database.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Supprimer les associations de la ligne avec les arrêts
    $query_delete_arrets = "DELETE FROM ligne_arret WHERE id_ligne = $id";
    mysqli_query($conn, $query_delete_arrets);

    // Supprimer la ligne
    $query = "DELETE FROM lignes WHERE id = $id";
    
    if (mysqli_query($conn, $query)) {
        header('Location: index.php?action=lignes_liste');
    } else {
        echo "Erreur de suppression : " . mysqli_error($conn);
    }
} else {
    echo "Aucune ligne spécifiée pour la suppression.";
}
?>
