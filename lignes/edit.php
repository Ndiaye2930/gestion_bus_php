<?php
// lignes/edit.php
include('../config/database.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $numero = $_POST['numero'];
    $nombre_km = $_POST['nombre_km'];
    $tarif = $_POST['tarif'];
    $arrets = $_POST['arrets'];  // Tableau d'IDs d'arrêts associés

    // Mettre à jour la ligne
    $query = "UPDATE lignes SET numero = '$numero', nombre_km = '$nombre_km', tarif = '$tarif' WHERE id = $id";
    
    if (mysqli_query($conn, $query)) {
        // Supprimer les associations existantes avec les arrêts
        $query_delete_arrets = "DELETE FROM ligne_arrets WHERE id_ligne = $id";
        mysqli_query($conn, $query_delete_arrets);

        // Ajouter les nouvelles associations d'arrêts
        foreach ($arrets as $arret_id) {
            $query_arret = "INSERT INTO ligne_arret (id_ligne, id_arret) VALUES ($id, $arret_id)";
            mysqli_query($conn, $query_arret);
        }

        // Rediriger vers la liste des lignes
        header('Location: index.php?action=lignes_liste');
    } else {
        echo "Erreur de mise à jour : " . mysqli_error($conn);
    }
} else {
    // Récupérer les données de la ligne à éditer
    $id = $_GET['id'];
    $query = "SELECT * FROM lignes WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $ligne = mysqli_fetch_assoc($result);

    // Récupérer les arrêts associés à la ligne
    $query_arrets_associes = "SELECT arret_id FROM ligne_arrets WHERE ligne_id = $id";
    $result_arrets_associes = mysqli_query($conn, $query_arrets_associes);
    $arrets_associes = [];
    while ($arret_associe = mysqli_fetch_assoc($result_arrets_associes)) {
        $arrets_associes[] = $arret_associe['arret_id'];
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
    <h2>Modifier la ligne</h2>
    <form action="index.php?action=lignes_edit" method="POST">
        <input type="hidden" name="id" value="<?= $ligne['id'] ?>">
        <div class="form-group">
            <label for="numero">Numéro de la ligne:</label>
            <input type="text" class="form-control" id="numero" name="numero" value="<?= $ligne['numero'] ?>" required>
        </div>
        <div class="form-group">
            <label for="nombre_km">Nombre de kilomètres:</label>
            <input type="number" class="form-control" id="nombre_km" name="nombre_km" value="<?= $ligne['nombre_km'] ?>" required>
        </div>
        <div class="form-group">
            <label for="tarif">Tarif:</label>
            <input type="number" class="form-control" id="tarif" name="tarif" value="<?= $ligne['tarif'] ?>" required>
        </div>
        <div class="form-group">
            <label for="arrets">Sélectionner des arrêts associés:</label>
            <select multiple class="form-control" id="arrets" name="arrets[]" required>
                <?php
                // Récupérer tous les arrêts
                $query_arrets = "SELECT * FROM arrets";
                $result_arrets = mysqli_query($conn, $query_arrets);
                while ($arret = mysqli_fetch_assoc($result_arrets)) {
                    $selected = in_array($arret['id'], $arrets_associes) ? 'selected' : '';
                    echo "<option value='" . $arret['id'] . "' $selected>" . $arret['nom'] . "</option>";
                }
                ?>
            </select>
        </div>
        <button type="submit" class="btn btn-dark">Mettre à jour</button>
    </form>
</div>


