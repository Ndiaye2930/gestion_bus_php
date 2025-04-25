<?php
include('../config/database.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = $_POST['numero'];
    $nom = $_POST['nom'];
    $lignes = $_POST['lignes']; // Tableau des lignes sélectionnées

    // Insérer l'arrêt dans la base de données
    $query = "INSERT INTO arrets (numero, nom) VALUES ('$numero', '$nom')";
    if (mysqli_query($conn, $query)) {
        $id_arret = mysqli_insert_id($conn); // Récupérer l'ID de l'arrêt ajouté

        // Associer l'arrêt aux lignes sélectionnées
        foreach ($lignes as $id_ligne) {
            $query_lignes = "INSERT INTO ligne_arrets (id_ligne, id_arret) VALUES ($id_ligne, $id_arret)";
            mysqli_query($conn, $query_lignes);
        }

        // Redirection après ajout
        header('Location: index.php?action=arrets_liste');
        exit();
    } else {
        echo "Erreur : " . mysqli_error($conn);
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
    <h2>Ajouter un Arrêt</h2>
    <form action="index.php?action=arret_add" method="POST">
        <div class="form-group">
            <label for="numero">Numéro de l'arrêt:</label>
            <input type="text" class="form-control" id="numero" name="numero" required>
        </div>
        <div class="form-group">
            <label for="nom">Nom de l'arrêt:</label>
            <input type="text" class="form-control" id="nom" name="nom" required>
        </div>
        <div class="form-group">
            <label for="lignes">Lignes associées:</label>
            <select multiple class="form-control" id="lignes" name="lignes[]" required>
                <?php
                // Récupérer toutes les lignes
                $query_lignes = "SELECT * FROM lignes";
                $result_lignes = mysqli_query($conn, $query_lignes);
                while ($ligne = mysqli_fetch_assoc($result_lignes)) {
                    echo "<option value='" . $ligne['id'] . "'>" . $ligne['numero'] . "</option>";
                }
                ?>
            </select>
        </div>
        <button type="submit" class="btn btn-dark">Ajouter</button>
    </form>
</div>
