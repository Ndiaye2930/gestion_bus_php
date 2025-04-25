<?php
require_once('../config/database.php');

$message = "";

if (isset($_POST['valider'])) {
    $id_trajet = $_POST['id_trajet'];
    $nb_tickets_vendus = $_POST['nb_tickets_vendus'];

    // Vérifier le nombre de tickets disponibles pour ce trajet
    $query = "SELECT nb_tickets_disponibles FROM trajets WHERE id = '$id_trajet'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $trajet = mysqli_fetch_assoc($result);
        $tickets_disponibles = $trajet['nb_tickets_disponibles'];

        // Vérifier que le nombre de tickets vendus ne dépasse pas les disponibles
        if ($nb_tickets_vendus > $tickets_disponibles) {
            $message = "<div class='alert alert-danger'>Erreur : Vous ne pouvez pas vendre plus de tickets que disponibles !</div>";
        } else {
            // Mettre à jour le trajet avec le nombre de tickets vendus
            $update_query = "UPDATE trajets SET nb_tickets_vendus = '$nb_tickets_vendus' WHERE id = '$id_trajet'";
            if (mysqli_query($conn, $update_query)) {
                $message = "<div class='alert alert-success'>Trajet validé avec succès</div>";
                header("location: index.php?action=trajets_liste"); // Redirection après validation
                exit();
            } else {
                $message = "<div class='alert alert-danger'>Erreur : " . mysqli_error($conn) . "</div>";
            }
        }
    } else {
        $message = "<div class='alert alert-warning'>Erreur : Trajet non trouvé.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Validation des Trajets</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-black text-white">
    <div class="container">
        <h2 class="mt-4">Validation des Trajets</h2>

        <?php echo $message; ?>

        <form action="trajets_valider" method="POST">
            <div class="mb-3">
                <label for="trajet" class="form-label">Sélectionner un Trajet :</label>
                <select name="id_trajet" class="form-control" required>
                    <option value="">-- Sélectionner un trajet --</option>
                    <?php
                    $trajets = mysqli_query($conn, "SELECT t.id, t.date, t.type, t.nb_tickets_disponibles, l.numero AS ligne, 
                                                    CONCAT(c.nom, ' ', c.prenom) AS conducteur 
                                                    FROM trajets t 
                                                    JOIN lignes l ON t.id_ligne = l.id 
                                                    JOIN conducteurs c ON t.id_conducteur = c.id
                                                    WHERE t.nb_tickets_vendus IS NULL OR t.nb_tickets_vendus = 0");

                    while ($trajet = mysqli_fetch_assoc($trajets)) {
                        echo "<option value='" . $trajet['id'] . "'>
                                Trajet " . $trajet['type'] . " - Ligne " . $trajet['ligne'] . " (" . $trajet['date'] . ") 
                                - Conducteur : " . $trajet['conducteur'] . " 
                                - Tickets Dispo : " . $trajet['nb_tickets_disponibles'] . "
                              </option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="tickets" class="form-label">Nombre de tickets vendus :</label>
                <input type="number" name="nb_tickets_vendus" class="form-control" required min="1">
            </div>

            <button type="submit" name="valider" class="btn btn-dark">Valider le Trajet</button>
        </form>
    </div>
</body>
</html>
