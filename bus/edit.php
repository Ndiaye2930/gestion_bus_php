<?php
// bus/edit.php
require_once('../config/database.php');

// Vérifier si un ID est fourni
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Erreur : ID non fourni.");
}

$id = $_GET['id']; // On garde l'ID tel quel pour éviter les problèmes

// Récupérer les infos du bus
$query = "SELECT * FROM bus WHERE id = '$id'";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Erreur : Bus introuvable.");
}

$bus = mysqli_fetch_assoc($result);

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $immatriculation = $_POST['immatriculation'];
    $type = $_POST['type'];
    $kilometrage = $_POST['kilometrage'];
    $places = $_POST['nombre_places'];
    $etat = $_POST['etat'];

    // Mettre à jour le bus
    $query = "UPDATE bus SET 
                immatriculation = '$immatriculation', 
                type = '$type', 
                kilometrage = '$kilometrage', 
                nombre_places = '$places', 
                etat = '$etat' 
              WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        header('Location: index.php?action=bus_liste');
        exit();
    } else {
        echo "Erreur lors de la mise à jour : " . mysqli_error($conn);
    }
}
?>

<style>
    body {
        background: black;
        color: white;
    }
    .form-control {
        background: black;
        color: white;
    }
</style>

<div class="container">
    <h2>Modifier un bus</h2>
    <form action="index.php?action=bus_edit&id=<?= $id ?>" method="POST">
        <input type="hidden" name="id" value="<?= $bus['id'] ?>">

        <div class="form-group">
            <label for="immatriculation">Immatriculation:</label>
            <input type="text" class="form-control" id="immatriculation" name="immatriculation" value="<?= $bus['immatriculation'] ?>" required>
        </div>

        <div class="form-group">
            <label for="type">Type:</label>
            <select class="form-control" id="type" name="type" required>
                <option value="">Selectionner un</option>
                <option value="DDD" <?= ($bus['type'] == 'DDD') ? 'selected' : '' ?>>DDD</option>
                <option value="TATA" <?= ($bus['type'] == 'TATA') ? 'selected' : '' ?>>TATA</option>
                <option value="CAR RAPIDE" <?= ($bus['type'] == 'CAR RAPIDE') ? 'selected' : '' ?>>CAR RAPIDE</option>
            </select>
        </div>

        <div class="form-group">
            <label for="kilometrage">Kilométrage:</label>
            <input type="number" class="form-control" id="kilometrage" name="kilometrage" value="<?= $bus['kilometrage'] ?>" required>
        </div>

        <div class="form-group">
            <label for="nombre_places">Nombre de places:</label>
            <input type="number" class="form-control" id="nombre_places" name="nombre_places" value="<?= $bus['nombre_places'] ?>" required>
        </div>

        <div class="form-group">
            <label for="etat">État:</label>
            <select name="etat" id="etat" class="form-control" required>
                <option value="En circulation" <?= ($bus['etat'] == 'En circulation') ? 'selected' : '' ?>>En circulation</option>
                <option value="Hors circulation" <?= ($bus['etat'] == 'Hors circulation') ? 'selected' : '' ?>>Hors circulation</option>
            </select>
        </div>

        <button type="submit" class="btn btn-dark">Mettre à jour</button>
    </form>
</div>
