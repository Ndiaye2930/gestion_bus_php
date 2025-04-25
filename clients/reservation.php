<?php
session_start();
require_once '../config/database.php'; // Connexion à la base de données

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php"); // Rediriger vers la page de connexion si non connecté
    exit();
}

$user_id = $_SESSION['user_id']; // ID de l'utilisateur connecté

// Récupérer les trajets disponibles
$query = "SELECT t.id, t.type, t.date, t.nb_tickets_disponibles, t.nb_tickets_vendus, 
                 b.immatriculation AS bus, 
                 CONCAT(c.nom, ' ', c.prenom) AS conducteur,
                 l.numero AS ligne
          FROM trajets t
          JOIN bus b ON t.id_bus = b.id
          JOIN conducteurs c ON t.id_conducteur = c.id
          JOIN lignes l ON t.id_ligne = l.id"; // Requête pour récupérer les informations pertinentes
$result = mysqli_query($conn, $query);

// Afficher un message d'erreur si la requête échoue
if (!$result) {
    echo "Erreur dans la requête SQL : " . mysqli_error($conn);
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation de Trajet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #333; color: white;">
    <div class="container mt-5">
        <h2 class="text-center mb-4">Trajets Disponibles</h2>

        <!-- Table pour afficher les trajets planifiés -->
        <table class="table table-dark">
            <thead>
                <tr>
                    <th scope="col">Type de Trajet</th>
                    <th scope="col">Date</th>
                    <th scope="col">Bus</th>
                    <th scope="col">Conducteur</th>
                    <th scope="col">Ligne</th>
                    <th scope="col">Tickets Disponibles</th>
                    <th scope="col">Réserver</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($trajet = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $trajet['type']; ?></td>
                        <td><?php echo $trajet['date']; ?></td>
                        <td><?php echo $trajet['bus']; ?></td>
                        <td><?php echo $trajet['conducteur']; ?></td>
                        <td><?php echo $trajet['ligne']; ?></td>
                        <td><?php echo $trajet['nb_tickets_disponibles']; ?></td>
                        <td>
                            <!-- Si le trajet a des tickets disponibles, afficher un bouton de réservation -->
                            <?php if ($trajet['nb_tickets_disponibles'] > 0): ?>
                                <form action="confirmation_reservation.php" method="POST">
                                    <input type="hidden" name="id_trajet" value="<?php echo $trajet['id']; ?>">
                                    <div class="mb-3">
                                        <label for="nb_tickets_<?php echo $trajet['id']; ?>" class="form-label">Nombre de tickets</label>
                                        <input type="number" class="form-control" id="nb_tickets_<?php echo $trajet['id']; ?>" name="nb_tickets" min="1" max="<?php echo $trajet['nb_tickets_disponibles']; ?>" required>
                                        <small class="form-text text-muted">Vous pouvez réserver jusqu'à <?php echo $trajet['nb_tickets_disponibles']; ?> tickets.</small>
                                    </div>
                                    <button type="submit" class="btn btn-success">Réserver</button>
                                </form>
                            <?php else: ?>
                                <span class="text-danger">Aucun ticket disponible</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Ajouter le script Bootstrap via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
