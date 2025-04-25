<?php
include('../config/database.php');

if (isset($_GET['id'])) {
    $id_arret = $_GET['id'];

    // Récupérer les informations de l'arrêt
    $query = "SELECT * FROM arrets WHERE id = $id_arret";
    $result = mysqli_query($conn, $query);
    $arret = mysqli_fetch_assoc($result);

    // Récupérer les lignes associées à cet arrêt
    $query_lignes_associees = "SELECT id_ligne FROM ligne_arrets WHERE id_arret = $id_arret";
    $result_lignes_associees = mysqli_query($conn, $query_lignes_associees);
    $lignes_associees = [];
    while ($row = mysqli_fetch_assoc($result_lignes_associees)) {
        $lignes_associees[] = $row['id_ligne'];
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numero = $_POST['numero'];
        $nom = $_POST['nom'];
        $lignes = $_POST['lignes']; // Lignes sélectionnées pour cet arrêt

        // Mettre à jour les informations de l'arrêt
        $query_update = "UPDATE arrets SET numero='$numero', nom='$nom' WHERE id=$id_arret";
        mysqli_query($conn, $query_update);

        // Supprimer les anciennes associations
        mysqli_query($conn, "DELETE FROM ligne_arrets WHERE id_arret = $id_arret");

        // Ajouter les nouvelles associations
        foreach ($lignes as $id_ligne) {
            $query_insert = "INSERT INTO ligne_arrets (id_ligne, id_arret) VALUES ($id_ligne, $id_arret)";
            mysqli_query($conn, $query_insert);
        }

        // Redirection après modification
        header('Location: index.php?action=arrets_liste');
        exit();
    }
}
?>

<style>
    body {
        background: black;
        color: white;
    }
    .container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
    }
    .form-control {
        background: black;
        color: white;
        border: 1px solid #6c757d;
    }
    .btn-dark {
        background-color: dark;
        color: white;
        border: none;
        padding: 10px 20px;
        cursor: pointer;
    }
    label {
        font-weight: bold;
        margin-bottom: 10px;
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
    }
</style>

<div class="container">
    <h2>Modifier l'Arrêt</h2>
    <form action="index.php?action=arrets_edit&id=<?= $id_arret ?>" method="POST">
        <div class="form-group">
            <label for="numero">Numéro de l'arrêt:</label>
            <input type="text" class="form-control" id="numero" name="numero" value="<?= $arret['numero'] ?>" required>
        </div>
        <div class="form-group">
            <label for="nom">Nom de l'arrêt:</label>
            <input type="text" class="form-control" id="nom" name="nom" value="<?= $arret['nom'] ?>" required>
        </div>
        <div class="form-group">
            <label for="lignes">Lignes associées:</label>
            <select multiple class="form-control" id="lignes" name="lignes[]" required>
                <?php
                // Récupérer toutes les lignes
                $query_lignes = "SELECT * FROM lignes";
                $result_lignes = mysqli_query($conn, $query_lignes);
                while ($ligne = mysqli_fetch_assoc($result_lignes)) {
                    // Vérifier si la ligne est déjà associée
                    $selected = in_array($ligne['id'], $lignes_associees) ? "selected" : "";
                    echo "<option value='" . $ligne['id'] . "' $selected>" . $ligne['numero'] . "</option>";
                }
                ?>
            </select>
        </div>
        <button type="submit" class="btn btn-dark">Modifier</button>
    </form>
</div>
