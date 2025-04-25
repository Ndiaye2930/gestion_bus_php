<?php
require_once('../config/database.php');

$query = "SELECT * FROM bus";
$result = mysqli_query($conn, $query);
?>

<style>
    body {
        background: black;
        color: white;
    }
    .table {
        background: black;
        color: white;
    }
</style>

<div class="container">
    <h2>Liste des bus</h2>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Immatriculation</th>
                <th>Type</th>
                <th>Kilométrage</th>
                <th>Nombre de places</th>
                <th>État</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($bus = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $bus['id'] ?></td>
                <td><?= $bus['immatriculation'] ?></td>
                <td><?= $bus['type'] ?></td>
                <td><?= $bus['kilometrage'] ?></td>
                <td><?= $bus['nombre_places'] ?></td>
                <td><?= $bus['etat'] ?></td>
                <td>
                    <a href="index.php?action=bus_edit&id=<?= $bus['id'] ?>" class="btn btn-dark">Modifier</a>
                    <a href="index.php?action=bus_delete&id=<?= $bus['id'] ?>" class="btn btn-danger" onclick="return confirm('Supprimer ce bus ?');">Supprimer</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <a href="index.php?action=bus_add" class="btn btn-dark">Ajouter un bus</a>
</div>
