<?php
include('../config/database.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $immatriculation = $_POST['immatriculation'];
    $type = $_POST['type'];
    $kilometrage = $_POST['kilometrage'];
    $nombre_places = $_POST['nombre_places'];
    $etat = $_POST['etat'];

    $query = "INSERT INTO bus (immatriculation, type, kilometrage, nombre_places, etat) 
              VALUES ('$immatriculation', '$type', '$kilometrage', '$nombre_places', '$etat')";

    if (mysqli_query($conn, $query)) {
        header('Location: index.php?action=bus_liste');
        exit();
    } else {
        echo "Erreur : " . mysqli_error($conn);
    }
}
?>

<div class="container">
    <h2>Ajouter un bus</h2>
    <form action="index.php?action=bus_add" method="POST">
        <div class="form-group">
            <label for="immatriculation">Immatriculation:</label>
            <input type="text" class="form-control" id="immatriculation" name="immatriculation" required>
        </div>
        <div class="form-group">
            <label for="type">Type:</label>
            <select class="form-control" id="type" name="type" required>
                <option value="DDD">DDD</option>
                <option value="TATA">TATA</option>
                <option value="CAR RAPIDE">CAR RAPIDE</option>
            </select>
        </div>
        <div class="form-group">
            <label for="kilometrage">Kilométrage:</label>
            <input type="number" class="form-control" id="kilometrage" name="kilometrage" required>
        </div>
        <div class="form-group">
            <label for="nombre_places">Nombre de places:</label>
            <input type="number" class="form-control" id="nombre_places" name="nombre_places" required>
        </div>
        <div class="form-group">
            <label for="etat">État:</label>
            <select class="form-control" id="etat" name="etat" required>
                <option value="En circulation">En circulation</option>
                <option value="Hors circulation">Hors circulation</option>
            </select>
        </div>
        <button type="submit" class="btn btn-dark">Ajouter</button>
    </form>
</div>
