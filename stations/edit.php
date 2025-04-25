<?php
// stations/edit.php
include('../config/database.php');


// Récupérer l'id de la station à modifier
$id = $_GET['id'];
$query = "SELECT * FROM stations WHERE id = $id";
$result = mysqli_query($conn, $query);
$station = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $adresse = $_POST['adresse'];

    // Mettre à jour la station
    $query = "UPDATE stations SET nom = '$nom', adresse = '$adresse' WHERE id = $id";
    mysqli_query($conn, $query);

    header('Location: index.php?action=stations_liste');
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
    <h2>Modifier une station</h2>
    <form action="index.php?action=stations_edit&&id=<?= $station['id'] ?>" method="POST">
        <div class="form-group">
            <label for="nom">Nom de la station:</label>
            <input type="text" class="form-control" id="nom" name="nom" value="<?= $station['nom'] ?>" required>
        </div>
        <div class="form-group">
            <label for="adresse">Adresse:</label>
            <input type="text" class="form-control" id="adresse" name="adresse" value="<?= $station['adresse'] ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Mettre à jour</button>
    </form>
</div>


