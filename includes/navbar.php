

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Bus</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<style>
        

        .btn-logout:hover {
            background-color: black;
        
        }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="index.php">Gestion de Bus</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!--<li class="nav-item">
                <a class="nav-link" href="index.php?action=dashboard">Dashboard</a>-->
                    </li>
                    <!-- Affichage des liens selon les rôles -->
                    <?php if ($_SESSION['role'] == 'Admin'): ?>
                    <li class="nav-item">
                    <a class="nav-link" href="index.php?action=bus_liste">Bus</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=conducteurs_liste">Conducteurs</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=lignes_liste">Lignes</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=trajets_liste">Trajets</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=arrets_liste">Arrêts</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=stations_liste">Stations</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=stats">Statistiques</a>
                        </li>
                    <?php elseif ($_SESSION['role'] == 'RP'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=bus_liste">Bus</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=conducteurs_liste">Conducteurs</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=stats">Statistiques</a>
                        </li>
                    <?php elseif ($_SESSION['role'] == 'RT'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=trajets_liste">Trajets</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=lignes_liste">Lignes</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=arrets_liste">Arrêts</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=stations_liste">Stations</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=stats">Statistiques</a>
                        </li>
                    <?php endif; ?>
                    <!-- Profil de l'utilisateur -->
                    <li class="nav-item">
                        <span class="navbar-text">
                            Bonjour,<strong> <?= $_SESSION['name']; ?> </strong>
                            <img src="uploads/<?= $_SESSION['photo']; ?>" alt="Photo Profil" class="rounded-circle" width="30">
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-logout" href="logout.php">Déconnexion</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="" href="login.php">Se connecter</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Body Content -->
<div class="container mt-5">
