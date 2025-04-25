<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit;
}

// Connexion à la base de données
require_once '../config/database.php';
$user_id = $_SESSION['user_id'];

// Récupérer les informations de l'utilisateur avec une requête préparée
$query = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id); // "i" signifie que l'on passe un entier
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// Vérifier si la photo de profil existe, sinon afficher une image par défaut
$photo = $user['photo'] ? $user['photo'] : 'default_profile_picture.jpg';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord Client</title>
    <!-- Ajout de Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-body {
            background-color: black;
            color: white;
        }
        body {
            background-color: black;
            color: white;
        }
        .card-header {
            background-color: dark;
            color: black;
        }
        .card {
            margin-top: 20px;
        }
        .btn-logout {
            background-color: dark;
            color: black;
        }
        .btn-logout:hover {
            background-color: black;
        }
        .profile-picture {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
        }
        .payment-option img {
            width: 50px;
            height: 50px;
            margin: 0 10px;
            cursor: pointer;
        }
    
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Gestion des Réservations</a>
            <div class="d-flex">
                <span class="navbar-text me-3">
                    Bonjour, <strong><?php echo $_SESSION['user_name']; ?></strong>
                </span>
                <a href="logout.php" class="btn btn-logout">Se déconnecter</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">
            <!-- Informations personnelles de l'utilisateur -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Mes Informations</h5>
                    </div>
                    <div class="card-body">
                        <!-- Afficher la photo de profil -->
                        <img src="../uploads/<?php echo $photo; ?>" alt="Photo de profil" class="profile-picture">
                        <p><strong>Nom:</strong> <?php echo $_SESSION['user_name']; ?></p>
                        <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
                    </div>
                </div>
            </div>

            <!-- Réservations -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Mes Réservations</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Ligne</th>
                                    <th>Type de Trajet</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                    <th>Moyen de Paiement</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Connexion à la base de données pour récupérer les réservations
                                $query = "SELECT * FROM reservations WHERE id_client = ?";
                                $stmt = mysqli_prepare($conn, $query);
                                mysqli_stmt_bind_param($stmt, "i", $user_id);
                                mysqli_stmt_execute($stmt);
                                $result = mysqli_stmt_get_result($stmt);

                                if ($result) {
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            echo "<tr>";
                                            echo "<td>" . $row['id'] . "</td>";
                                            echo "<td>" . $row['ligne'] . "</td>";
                                            echo "<td>" . $row['type_trajet'] . "</td>";
                                            echo "<td>" . $row['date_reservation'] . "</td>";
                                            echo "<td>" . $row['statut'] . "</td>";
                                            echo "<td>" . $row['moyen_paiement'] . "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center'>Aucune réservation trouvée.</td></tr>";
                                    }
                                } else {
                                    // Afficher l'erreur de la requête SQL si elle échoue
                                    echo "<tr><td colspan='6' class='text-center'>Erreur de requête: " . mysqli_error($conn) . "</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Réservation d'un bus -->
        <div class="row mt-5">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Réserver un bus</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="confirmation_reservation.php">
                            <div class="mb-3">
                                <label for="ligne" class="form-label">Choisir une ligne</label>
                                <select name="ligne" class="form-select" required>
                                    <?php
                                    // Récupérer les lignes disponibles
                                    $query_lignes = "SELECT * FROM lignes";
                                    $result_lignes = mysqli_query($conn, $query_lignes);
                                    if ($result_lignes) {
                                        while ($row_ligne = mysqli_fetch_assoc($result_lignes)) {
                                            echo "<option value='" . $row_ligne['id'] . "'>" . $row_ligne['numero'] . " - " . $row_ligne['tarif'] . " CFA</option>";
                                        }
                                    } else {
                                        echo "<option value='' disabled>Erreur de récupération des lignes</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Sélectionner les arrêts de départ et d'arrivée -->
                            <div class="mb-3">
                                <label for="depart" class="form-label">Arrêt de départ</label>
                                <select name="depart" class="form-select" required>
                                    <?php
                                    // Récupérer les arrêts de départ possibles
                                    $query_arrets = "SELECT * FROM arrets";
                                    $result_arrets = mysqli_query($conn, $query_arrets);
                                    if ($result_arrets) {
                                        while ($row_arret = mysqli_fetch_assoc($result_arrets)) {
                                            echo "<option value='" . $row_arret['id'] . "'>" . $row_arret['nom'] . "</option>";
                                        }
                                    } else {
                                        echo "<option value='' disabled>Erreur de récupération des arrêts</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="arrivee" class="form-label">Arrêt d'arrivée</label>
                                <select name="arrivee" class="form-select" required>
                                    <?php
                                    // Récupérer les arrêts d'arrivée possibles
                                    $result_arrets_arrivee = mysqli_query($conn, $query_arrets);
                                    if ($result_arrets_arrivee) {
                                        while ($row_arret = mysqli_fetch_assoc($result_arrets_arrivee)) {
                                            echo "<option value='" . $row_arret['id'] . "'>" . $row_arret['nom'] . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Sélectionner le moyen de paiement avec les logos -->
                            <div class="mb-3">
                                <label for="paiement" class="form-label">Moyen de paiement</label>
                                <div class="payment-option">
                                    <label>
                                        <input type="radio" name="paiement" value="Wave" required>
                                        <img src="../assets/images/wave.png" alt="Wave Logo">
                                    </label>
                                    <label>
                                        <input type="radio" name="paiement" value="Orange Money" required>
                                        <img src="../assets/images/orange-money.png" alt="Orange Money Logo">
                                    </label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="date" class="form-label">Date de réservation</label>
                                <input type="date" name="date" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="type_trajet" class="form-label">Type de trajet</label>
                                <select name="type_trajet" class="form-select" required>
                                    <option value="Aller">Aller</option>
                                    <option value="Retour">Retour</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-dark">Réserver</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ajout de Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
