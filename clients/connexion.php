<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Connexion à la base de données et récupération des données du formulaire
    require_once '../config/database.php'; 
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Requête SQL classique pour vérifier l'utilisateur
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);
    
    // Si l'utilisateur existe dans la base de données
    if ($result) {
        $user = mysqli_fetch_assoc($result);

        // Vérification du mot de passe
        if ($user && password_verify($password, $user['password'])) {
            // Connexion réussie
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['prenom'] . ' ' . $user['nom'];
            header('Location: dashboard2.php'); // Rediriger vers la page d'accueil du client
            exit;  // S'assurer que l'exécution s'arrête après la redirection
        } else {
            echo "<div class='alert alert-danger mt-3' role='alert'>Email ou mot de passe incorrect.</div>";
        }
    } else {
        echo "<div class='alert alert-danger mt-3' role='alert'>Erreur dans la requête SQL.</div>";
    }
}
?>

<!-- Formulaire de connexion -->
<div class="container mt-5">
    <h2 class="text-center mb-4">Se connecter</h2>
    <form method="POST">
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" id="email" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control" id="password" required>
        </div>
        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Se connecter</button>
            <a href="forgot-password.php" class="text-decoration-none">Mot de passe oublié ?</a>
        </div>
    </form>
</div>

<!-- Ajout du CSS Bootstrap via CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
