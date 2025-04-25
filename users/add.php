<?php
// users/add.php
include('../config/database.php');
include('../includes/navbar.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer les données du formulaire
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Ajouter un utilisateur dans la base de données
    $query = "INSERT INTO users (nom, prenom, email, password, id_role) VALUES ('$nom', '$prenom', '$email', '$password', '$role')";
    mysqli_query($conn, $query);

    header('Location: liste.php');
}

?>

<div class="container">
    <h2>Ajouter un utilisateur</h2>
    <form action="add.php" method="POST">
        <div class="form-group">
            <label for="nom">Nom:</label>
            <input type="text" class="form-control" id="nom" name="nom" required>
        </div>
        <div class="form-group">
            <label for="prenom">Prénom:</label>
            <input type="text" class="form-control" id="prenom" name="prenom" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Mot de passe:</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="role">Rôle:</label>
            <select class="form-control" id="role" name="role" required>
                <option value="1">Admin</option>
                <option value="2">RP</option>
                <option value="3">RT</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Ajouter</button>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
