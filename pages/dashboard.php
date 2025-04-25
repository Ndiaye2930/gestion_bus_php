<?php
//session_start();

// Vérifie si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirige vers la page de connexion si l'utilisateur n'est pas connecté
    exit();
}

// Tableau de correspondance des rôles
$roles = [
    '1' => 'Admin',
    '2' => 'RP',  // Responsable de Parc
    '3' => 'RT'   // Responsable de Trajet
];

$userRole = $roles[$_SESSION['role']] ?? 'Inconnu';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gestion de Bus</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet"> <!-- Pour les icônes -->
    <style>
        .card-body {
            text-align: center;
            background-color: black;
        }
        .card-title {
            font-size: 1.5rem;
        }
        .card-icon {
            font-size: 3rem;
        }
        .card {
            margin-bottom: 20px;
        }
        .card-header {
            background-color: dark;
            color: black;
        }
        .container {
            margin-top: 20px;
        }
        body{
            background-color: black;
            color:white;
        }
    </style>
</head>
<body>

<?php require_once '../includes/navbar.php'; ?> <!-- Inclure la navbar -->

<div class="container">
    <div class="row">
        <?php if (isset($_SESSION['role'])): ?>
            
            <?php if ($userRole == 'Admin' || $userRole == 'RP'): ?>
                <!-- Card pour les Bus -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-bus card-icon"></i>
                            <h5 class="card-title">Bus</h5>
                        </div>
                        <div class="card-body">
                            <?php
                            $query = "SELECT COUNT(*) AS nombre_bus FROM bus";
                            $result = mysqli_query($conn, $query);
                            $row = mysqli_fetch_assoc($result);
                            $nombre_bus = $row['nombre_bus'];
                            ?>
                            <p>Nombre de Bus : <?= $nombre_bus ?></p>
                            <a href="index.php?action=bus_liste" class="btn btn-dark">Voir les Bus</a>
                        </div>
                    </div>
                </div>
                <!-- Card pour les Conducteurs -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-user card-icon"></i>
                            <h5 class="card-title">Conducteurs</h5>
                        </div>
                        <div class="card-body">
                            <?php
                            $query = "SELECT COUNT(*) AS nombre_conducteurs FROM conducteurs";
                            $result = mysqli_query($conn, $query);
                            $row = mysqli_fetch_assoc($result);
                            $nombre_conducteurs = $row['nombre_conducteurs'];
                            ?>
                            <p>Nombre de Conducteurs : <?= $nombre_conducteurs ?></p>
                            <a href="index.php?action=conducteurs_liste" class="btn btn-dark">Voir les Conducteurs</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($userRole == 'Admin' || $userRole == 'RT'): ?>
                <!-- Card pour les Lignes -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-road card-icon"></i>
                            <h5 class="card-title">Lignes</h5>
                        </div>
                        <div class="card-body">
                            <?php
                            $query = "SELECT COUNT(*) AS nombre_lignes FROM lignes";
                            $result = mysqli_query($conn, $query);
                            $row = mysqli_fetch_assoc($result);
                            $nombre_lignes = $row['nombre_lignes'];
                            ?>
                            <p>Nombre de Lignes : <?= $nombre_lignes ?></p>
                            <a href="index.php?action=lignes_liste" class="btn btn-dark">Voir les Lignes</a>
                        </div>
                    </div>
                </div>

               <!-- Card pour les Stations -->
               <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-map-marker-alt card-icon"></i>
                            <h5 class="card-title">Stations</h5>
                        </div>
                        <div class="card-body">
                            <?php
                            $query = "SELECT COUNT(*) AS nombre_stations FROM stations";
                            $result = mysqli_query($conn, $query);
                            $row = mysqli_fetch_assoc($result);
                            $nombre_stations = $row['nombre_stations'];
                            ?>
                            <p>Nombre de Stations : <?= $nombre_stations ?></p>
                            <a href="index.php?action=stations_liste" class="btn btn-dark">Voir les Stations</a>
                        </div>
                    </div>
                </div>

                 <!-- Card pour les Arrêts -->
                 <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-stop card-icon"></i>
                            <h5 class="card-title">Arrêts</h5>
                        </div>
                        <div class="card-body">
                            <?php
                            $query = "SELECT COUNT(*) AS nombre_arrets FROM arrets";
                            $result = mysqli_query($conn, $query);
                            $row = mysqli_fetch_assoc($result);
                            $nombre_arrets = $row['nombre_arrets'];
                            ?>
                            <p>Nombre d'Arrêts : <?= $nombre_arrets ?></p>
                            <a href="index.php?action=arrets_liste" class="btn btn-dark">Voir les Arrêts</a>
                        </div>
                    </div>
                </div>
             <!-- Card pour les Trajets -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-calendar-day card-icon"></i>
                            <h5 class="card-title">Trajets</h5>
                        </div>
                        <div class="card-body">
                            <?php
                            // Exécution de la requête pour récupérer le nombre de trajets
                            $query = "SELECT COUNT(*) AS nombre_trajets FROM trajets";
                            $result = mysqli_query($conn, $query);
                            $row = mysqli_fetch_assoc($result);
                            $nombre_trajets = $row['nombre_trajets'];
                            ?>
                            <p>Nombre de Trajets : <?= $nombre_trajets ?></p>
                            <a href="index.php?action=trajets_liste" class="btn btn-dark">Voir les Trajets</a>
                        </div>
                    </div>
                </div>

   
            <?php endif; ?>

            <!-- Card pour les Statistiques -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-chart-line card-icon"></i>
                        <h5 class="card-title">Statistiques</h5>
                    </div>
                    <div class="card-body">
                        <p>Voir les statistiques globales</p>
                        <a href="index.php?action=stats" class="btn btn-dark">Voir les Statistiques</a>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <p>Vous devez être connecté pour accéder à ce tableau de bord.</p>
        <?php endif; ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
