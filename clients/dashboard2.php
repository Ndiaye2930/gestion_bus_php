<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit;
}

// Récupérer les informations de l'utilisateur
$user_id = $_SESSION['user_id'];
require_once '../config/database.php';
$query = "SELECT * FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Si l'utilisateur est trouvé
if ($user) {
    $user_name = $user['prenom'] . ' ' . $user['nom'];
   // $user_photo = $user['photo']; // Lien vers la photo de profil
} else {
    echo "Utilisateur non trouvé";
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #1d1d1d;
            color: #fff;
        }
        .navbar {
            background-color: #343a40;
        }
        .navbar-brand {
            color: #fff !important;
        }
        .card {
            background-color: #212529;
            color: #fff;
        }
        .card-header {
            background-color: #343a40;
        }
        .card-body {
            padding: 20px;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }
        .navbar img {
            border-radius: 50%;
        }
    </style>
</head>
<body>

<!-- Barre de navigation -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">TRANSPORT URBAIN</a>
        <div class="d-flex align-items-center">
            <!-- Affichage de la photo du client -->
            <img src="../uploads/<?= $user_photo ? $user_photo : 'default-avatar.jpg' ?>" alt="Photo de profil" class="rounded-circle" width="40" height="40">
            <span class="ms-2"><?= $user_name ?></span>
            <a href="logout.php" class="btn btn-danger ms-3">Se déconnecter</a>
        </div>
    </div>
</nav>

<!-- Section principale -->
<div class="container mt-5">
    <h2>Bienvenue, <?= $user_name ?> !</h2>
    <p>Consultez vos informations, réservez un trajet, et accédez à l'historique de vos réservations.</p>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Mes Informations</h4>
                </div>
                <div class="card-body">
                    <p>Email : <?= $user['email'] ?></p>
                    <p>Nom : <?= $user_name ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Historique des Réservations</h4>
                </div>
                <div class="card-body">
                    <a href="historique.php" class="btn btn-info">Voir l'historique</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Réservation -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Réservez un trajet</h4>
                </div>
                <div class="card-body">
                    <a href="reservation.php" class="btn btn-primary">Réserver un trajet</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
