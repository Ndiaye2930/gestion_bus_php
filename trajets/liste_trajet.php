<?php
require_once('../config/database.php');

// Récupérer tous les trajets avec conducteur (Nom + Prénom)
$query = "SELECT t.id, t.type, t.date, t.nb_tickets_disponibles, t.nb_tickets_vendus, 
                    b.immatriculation AS bus, 
                    CONCAT(c.nom, ' ', c.prenom) AS conducteur, 
                    l.numero AS ligne
            FROM trajets t
            JOIN bus b ON t.id_bus = b.id
            JOIN conducteurs c ON t.id_conducteur = c.id
            JOIN lignes l ON t.id_ligne = l.id";
    $result = mysqli_query($conn, $query);
    ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Trajets</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-black text-white">
    <div class="container">
        <h2 class="mt-4">Liste des Trajets</h2>
        <table class="table table-dark table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Tickets Dispo</th>
                    <th>Tickets Vendus</th>
                    <th>Bus</th>
                    <th>Conducteur</th>
                    <th>Ligne</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($trajet = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $trajet['id'] ?></td>
                    <td><?= $trajet['type'] ?></td>
                    <td><?= $trajet['date'] ?></td>
                    <td><?= $trajet['nb_tickets_disponibles'] ?></td>
                    <td><?= $trajet['nb_tickets_vendus'] ?? 'Non validé' ?></td>
                    <td><?= $trajet['bus'] ?></td>
                    <td><?= $trajet['conducteur'] ?></td>
                    <td><?= $trajet['ligne'] ?></td>
                    <td>
                        <?php if ($trajet['nb_tickets_vendus'] !== null) { ?>
                            <span class="badge bg-success">Validé</span>
                        <?php } else { ?>
                            <span class="badge bg-warning text-dark">En attente</span>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <a href="../index.php?action=trajets_planifier" class="btn btn-dark">Ajouter un Trajet</a>
        <a href="../trajets/valider_trajets.php" class="btn btn-success">Valider un Trajet</a>
    </div>
</body>
</html>
