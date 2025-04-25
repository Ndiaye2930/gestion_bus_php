<?php
// users/delete.php
include('../config/database.php');
include('../includes/navbar.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM users WHERE id = $id";
    mysqli_query($conn, $query);
    header('Location: liste.php');
}

include('../includes/footer.php');
?>
