<?php
// stations/add.php
include('../config/database.php');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $adresse = $_POST['adresse'];

    // Ajouter la station
    $query = "INSERT INTO stations (nom, adresse) VALUES ('$nom', '$adresse')";
    mysqli_query($conn, $query);

    header('Location:index.php?action=stations_liste');
}
?>
<style>
    body{
        background: black;
        color: white;
    }
    .form-control{
        background: black;
        color: white;
    }
</style>

<div class="container">
    <h2>Ajouter une station</h2>
    <form action="index.php?action=stations_add" method="POST">
        <div class="form-group">
            <label for="nom">Nom de la station:</label>
            <input type="text" class="form-control" id="nom" name="nom" required>
        </div>
        <div class="form-group">
            <label for="adresse">Adresse:</label>
            <input type="text" class="form-control" id="adresse" name="adresse" required>
        </div>
        <button type="submit" class="btn btn-dark">Ajouter</button>
    </form>
</div>


