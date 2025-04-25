<?php
// users/edit.php
include('../config/database.php');
include('../includes/navbar.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM users WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer les données du formulaire
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Mettre à jour l'utilisateur
    $query = "UPDATE users SET nom='$nom', prenom='$prenom', email='$email', password='$password', id_role='$role' WHERE id=$id";
    mysqli_query($conn, $query);

    header('Location: liste.php');
}
?>

<div class="container">
    <h2>Modifier un utilisateur</h2>
    <form action="edit.php?id=<?= $user['id'] ?>" method="POST">
        <div class="form-group">
            <label for="nom">Nom:</label>
            <input type="text" class="form-control" id="nom" name="nom" value="<?= $user['nom'] ?>" required>
        </div>
        <div class="form-group">
            <label for="prenom">Prénom:</label>
            <input type="text" class="form-control" id="prenom" name="prenom" value="<?= $user['prenom'] ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= $user['email'] ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Mot de passe:</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="role">Rôle:</label>
            <select class="form-control" id="role" name="role" required>
                <option value="1" <?= $user['id_role'] == 1 ? 'selected' : '' ?>>Admin</option>
                <option value="2" <?= $user['id_role'] == 2 ? 'selected' : '' ?>>RP</option>
                <option value="3" <?= $user['id_role'] == 3 ? 'selected' : '' ?>>RT</option>
            </select>
        </div>
        <button type="submit" class="btn btn-warning">Modifier</button>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
