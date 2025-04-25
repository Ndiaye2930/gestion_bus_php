<?php
// stations/liste.php
include('../config/database.php');

// Récupérer toutes les stations
$query = "SELECT * FROM stations";
$result = mysqli_query($conn, $query);
?>

<style>
    body{
        background: black;
        color: white;
    }
    .table{
        background: black;
        color: white;
    }
</style>
<div class="container">
    <h2>Liste des stations</h2>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom de la station</th>
                <th>Adresse</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($station = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $station['id'] ?></td>
                <td><?= $station['nom'] ?></td>
                <td><?= $station['adresse'] ?></td>
                <td>
                    <a href="index.php?action=stations_edit&&id=<?= $station['id'] ?>" class="btn btn-dark">Modifier</a>
                    <a href="index.php?action=stations_delete&&id=<?= $station['id'] ?>" class="btn btn-danger">Supprimer</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <a href="index.php?action=stations_add" class="btn btn-dark">Ajouter une station</a>
</div>


