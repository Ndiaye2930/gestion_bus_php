<?php
// users/liste.php
include('../config/database.php');
include('../includes/navbar.php');

// Récupérer tous les utilisateurs
$query = "SELECT * FROM users";
$result = mysqli_query($conn, $query);
?>

<div class="container">
    <h2>Liste des utilisateurs</h2>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($user = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= $user['nom'] ?></td>
                <td><?= $user['prenom'] ?></td>
                <td><?= $user['email'] ?></td>
                <td><?= $user['id_role'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $user['id'] ?>" class="btn btn-primary">Modifier</a>
                    <a href="delete.php?id=<?= $user['id'] ?>" class="btn btn-danger">Supprimer</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <a href="add.php" class="btn btn-success">Ajouter un utilisateur</a>
</div>

<?php include('../includes/footer.php'); ?>
