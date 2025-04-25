<?php
session_start();
require_once '../config/database.php'; // Inclure la connexion à la base de données

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php"); // Rediriger vers la page de connexion si non connecté
    exit();
}

$user_id = $_SESSION['user_id']; // Récupérer l'ID de l'utilisateur connecté

// Sélectionner les réservations de l'utilisateur en utilisant l'id_client
$query = "SELECT * FROM reservations WHERE id_client = '$user_id'";

// Exécution de la requête
$result = mysqli_query($conn, $query);

// Vérification du nombre de résultats
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des Réservations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #333; color: white;">
    
    <div class="container mt-5">
        <h2 class="text-center mb-4">Historique des Réservations</h2>

        <?php if ($result): ?>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <table class="table table-dark">
                    <thead>
                        <tr>
                            <th scope="col">Numéro du Ticket</th>
                            <th scope="col">Date de Réservation</th>
                            <th scope="col">Tarif (CFA)</th>
                            <th scope="col">Statut</th>
                            <th scope="col">Moyen de Paiement</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($reservation = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $reservation['numero_ticket']; ?></td>
                                <td><?php echo $reservation['date_reservation']; ?></td>
                                <td><?php echo $reservation['tarif']; ?> CFA</td>
                                <td><?php echo $reservation['statut']; ?></td>
                                <td><?php echo $reservation['moyen_paiement']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-info" role="alert">Aucune réservation trouvée.</div>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert alert-danger" role="alert">Erreur dans la requête SQL.</div>
        <?php endif; ?>
    </div>

    <!-- Ajouter le script Bootstrap via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
