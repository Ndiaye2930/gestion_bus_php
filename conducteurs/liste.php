
<?php
// conducteurs/liste.php
require_once ('../config/database.php');
//include('../includes/navbar.php');

// Récupérer tous les conducteurs
$query = "SELECT * FROM conducteurs";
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
    <h2>Liste des conducteurs</h2>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Matricule</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Téléphone</th>
                <th>Type de permis</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($conducteur = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $conducteur['id'] ?></td>
                <td><?= $conducteur['matricule'] ?></td>
                <td><?= $conducteur['nom'] ?></td>
                <td><?= $conducteur['prenom'] ?></td>
                <td><?= $conducteur['telephone'] ?></td>
                <td><?= $conducteur['type_permis'] ?></td>
                <td>
                <a href="index.php?action=conducteurs_edit&&id=<?= $conducteur['id'] ?>" class="btn btn-dark">Modifier</a>
                <a href="index.php?action=conducteurs_delete&&id=<?= $conducteur['id'] ?>" class="btn btn-danger">Supprimer</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <a href="index.php?action=conducteurs_add" class="btn btn-dark">Ajouter un conducteur</a>
</div>

