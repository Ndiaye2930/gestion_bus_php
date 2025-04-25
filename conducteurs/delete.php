<?php
// conducteurs/delete.php
include('../config/database.php');
include('../includes/navbar.php');

// Vérifier si un id est passé
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Supprimer le conducteur
    $query = "DELETE FROM conducteurs WHERE id = $id";
    mysqli_query($conn, $query);
}

header('Location: index.php?action=conducteurs_liste');
?>

<?php include('../includes/footer.php'); ?>
