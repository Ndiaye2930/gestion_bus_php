<?php
require_once ('../config/database.php');

if (isset($_POST['planifier'])) {
    $date = $_POST['date'];
    $type = $_POST['type'];
    $id_ligne = $_POST['id_ligne'];
    $id_bus = $_POST['id_bus'];
    $id_conducteur = $_POST['id_conducteur'];
    $nb_tickets_disponibles = $_POST['nb_tickets_disponibles'];

    $query = "INSERT INTO trajets (date, type, id_ligne, id_bus, id_conducteur, nb_tickets_disponibles) 
              VALUES ('$date', '$type', '$id_ligne', '$id_bus', '$id_conducteur', '$nb_tickets_disponibles')";

    if (mysqli_query($conn, $query)) {
        header ('location: index.php?action=trajets_liste');
    } else {
        echo "Erreur : " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Planifier un Trajet</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-black text-white">
    <div class="container">
        <h2 class="mt-4">Planifier un Trajet</h2>
        <form action="trajets_planifier" method="POST">
            <div class="mb-3">
                <label for="date" class="form-label">Date :</label>
                <input type="date" name="date" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="type" class="form-label">Type :</label>
                <select name="type" class="form-control" required>
                    <option value="Aller">Aller</option>
                    <option value="Retour">Retour</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="ligne" class="form-label">Ligne :</label>
                <select name="id_ligne" class="form-control" required>
                    <?php
                    $lignes = mysqli_query($conn, "SELECT * FROM lignes");
                    while ($ligne = mysqli_fetch_assoc($lignes)) {
                        echo "<option value='" . $ligne['id'] . "'>Ligne " . $ligne['numero'] . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="bus" class="form-label">Bus :</label>
                <select name="id_bus" class="form-control" required>
                    <?php
                    $bus = mysqli_query($conn, "SELECT * FROM bus");
                    while ($b = mysqli_fetch_assoc($bus)) {
                        echo "<option value='" . $b['id'] . "'>" . $b['immatriculation'] . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="conducteur" class="form-label">Conducteur :</label>
                <select name="id_conducteur" class="form-control" required>
                    <?php
                    $conducteurs = mysqli_query($conn, "SELECT * FROM conducteurs");
                    while ($c = mysqli_fetch_assoc($conducteurs)) {
                        echo "<option value='" . $c['id'] . "'>" . $c['nom'] . " " . $c['prenom'] . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="tickets" class="form-label">Nombre de tickets disponibles :</label>
                <input type="number" name="nb_tickets_disponibles" class="form-control" required>
            </div>

            <button type="submit" name="planifier" class="btn btn-dark">Planifier</button>
        </form>
    </div>
</body>
</html>
