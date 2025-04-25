<?php
// Inclure la connexion à la base de données
require_once ('./../config/database.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer les données du formulaire
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $id_role = isset($_POST['id_role']) ? intval($_POST['id_role']) : 0;
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    // Vérifier si l'email existe déjà
    $check_email = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check_email) > 0) {
        echo "Cet email est déjà utilisé.";
        exit;
    }

    // Vérifier si le rôle existe
    $check_role = mysqli_query($conn, "SELECT * FROM roles WHERE id = '$id_role'");
    if (mysqli_num_rows($check_role) == 0) {
        echo "Le rôle sélectionné n'existe pas.";
        exit;
    }

    // Gestion de l'upload de la photo
    $photo = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $photo_name = $_FILES['photo']['name'];
        $photo_tmp_name = $_FILES['photo']['tmp_name'];
        $photo_ext = strtolower(pathinfo($photo_name, PATHINFO_EXTENSION));
        $photo_new_name = uniqid('', true) . '.' . $photo_ext;
        $photo_path = $upload_dir . $photo_new_name;

        if (in_array($photo_ext, ['jpg', 'jpeg', 'png', 'gif'])) {
            if (move_uploaded_file($photo_tmp_name, $photo_path)) {
                $photo = $photo_new_name;
            } else {
                echo "Erreur lors de l'upload de la photo.";
                exit;
            }
        } else {
            echo "Le fichier doit être une image (jpg, jpeg, png, gif).";
            exit; 
        }
    }

    // Insérer l'utilisateur dans la base de données
    $sql = "INSERT INTO users (nom, prenom, email, password, id_role, photo, email_verified) 
            VALUES ('$nom', '$prenom', '$email', '$password_hashed', '$id_role', '$photo', 0)";
    
    // Vérifier et exécuter la requête
    if (mysqli_query($conn, $sql)) {
        echo "Inscription réussie!";
        header('location = login.php');
    } else {
        echo "Erreur lors de l'inscription : " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Envoi d'email - Test</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>





<div class="container mt-5">
    <h2 class="text-center">S'inscrire</h2>
    <form method="POST" enctype="multipart/form-data" class="mt-4">
        
        <div class="form-group">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" class="form-control" required>
        </div>
        <!-- Prénom -->
        <div class="form-group">
            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" class="form-control" required>
        </div>
        <!-- Email -->
        <div class="form-group mt-3">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" class="form-control" required>
        </div>

        <!-- Mot de passe -->
        <div class="form-group mt-3">
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>
        <div class="form-group mt-3">
        <label for="type_permis">Role:</label>
        <select name="id_role">
        <option value="1">Admin</option>
        <option value="2">Responsable de Parc</option>
        <option value="3">Responsable de Trajet</option>
        <option value="4">Client</option>
        </select>
        </div>

        <!-- Photo de profil -->
        <div class="form-group mt-3">
            <label for="photo">Photo de profil :</label>
            <input type="file" id="photo" name="photo" class="form-control-file" required>
        </div>

        <!-- Bouton d'inscription -->
        <button type="submit" class="btn btn-primary mt-4 w-100">S'inscrire</button>
    </form>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>