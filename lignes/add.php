<?php
// lignes/add.php
include('../config/database.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $numero = $_POST['numero'];
    $nombre_km = $_POST['nombre_km'];
    $tarif = $_POST['tarif'];
    $arrets = $_POST['arrets'];  // Tableau d'IDs d'arrêts associés

    // Ajouter la ligne dans la base de données
    $query = "INSERT INTO lignes (numero, nombre_km, tarif) VALUES ('$numero', '$nombre_km', '$tarif')";
    
    if (mysqli_query($conn, $query)) {
        // Récupérer l'ID de la nouvelle ligne
        $ligne_id = mysqli_insert_id($conn);

        // Associer les arrêts à la ligne
        foreach ($arrets as $arret_id) {
            $query_arret = "INSERT INTO ligne_arret (id_ligne, id_arret) VALUES ($ligne_id, $arret_id)";
            mysqli_query($conn, $query_arret);
        }

        // Rediriger vers la liste des lignes
        header('Location: index.php?action=lignes_liste');
    } else {
        echo "Erreur SQL : " . mysqli_error($conn);
    }
}
?>
 <style>
    body{
        background: black;
        color: white;
    }
    .form-control{
        background: black;
        color: white;
    }
    </style>
<div class="container">
    <h2>Ajouter une ligne</h2>
    <form action="index.php?action=lignes_add" method="POST">
        <div class="form-group">
            <label for="numero">Numéro de la ligne:</label>
            <input type="text" class="form-control" id="numero" name="numero" required>
        </div>
        <div class="form-group">
            <label for="nombre_km">Nombre de kilomètres:</label>
            <input type="number" class="form-control" id="nombre_km" name="nombre_km" required>
        </div>
        <div class="form-group">
            <label for="tarif">Tarif:</label>
            <input type="number" class="form-control" id="tarif" name="tarif" required>
        </div>
       <div class="form-group">
             <label for="arrets">Sélectionner des arrêts associés:</label>
            <select multiple class="form-control" id="arrets" name="arrets[]" required>
                <?php
                // Récupérer tous les arrêts
                $query_arrets = "SELECT * FROM arrets";
                $result_arrets = mysqli_query($conn, $query_arrets);
                while ($arret = mysqli_fetch_assoc($result_arrets)) {
                    echo "<option value='" . $arret['id'] . "'>" . $arret['nom'] . "</option>";
                } 
                ?>
            </select>
        </div>
        <button type="submit" class="btn btn-dark">Ajouter</button>
    </form>
</div>


