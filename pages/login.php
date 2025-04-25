<?php
session_start(); // Assurez-vous que session_start() est appelé avant d'utiliser $_SESSION
require_once './../config/database.php';  // Inclure la connexion à la base de données

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Vérification de l'utilisateur dans la base de données
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    // Si l'utilisateur existe dans la base de données
    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Vérification du mot de passe
        if ($password == $user['password']) {  // Vérifie si le mot de passe est correct
            // Authentification réussie
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['id_role'];
            $_SESSION['name'] = $user['prenom'] . ' ' . $user['nom'];
            $_SESSION['photo'] = $user['photo'];

            // Redirection vers le tableau de bord après authentification
            header("Location: index.php?action=dashboard");
            exit();
        } else {
            echo "<div class='alert alert-danger' role='alert'>Mot de passe incorrect.</div>";
        }
    } else {
        echo "<div class='alert alert-danger' role='alert'>Aucun utilisateur trouvé avec cet email.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Se connecter - Gestion de Bus</title>
    <!-- Lien vers le CSS de Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121212; /* Fond noir pour la page */
            color: white; /* Texte clair pour la page */
        }
        .card {
            background-color: #1e1e1e; /* Fond de la carte sombre */
            color: white;
        }
        .card-header {
            background-color: #333333; /* Fond sombre pour l'entête */
        }
        .btn-primary {
            background-color: #007bff;
        }
        .alert {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center">
                    <h2>Se connecter</h2>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-group">
                            <label for="email">Email :</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group mt-3">
                            <label for="password">Mot de passe :</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-dark mt-4 w-100">Se connecter</button>
                    </form>
                    <div class="mt-3">
                        <a href="register.php" class="text-white">Créer un compte</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Lien vers le JS de Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
