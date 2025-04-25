<?php
// conducteurs/add.php
require_once ('../config/database.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $matricule = $_POST['matricule'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $telephone = $_POST['telephone'];
    $type_permis = $_POST['type_permis'];

    // Ajouter le conducteur
    $query = "INSERT INTO conducteurs (matricule, nom, prenom, telephone, type_permis) VALUES ('$matricule', '$nom', '$prenom', '$telephone', '$type_permis')";
    mysqli_query($conn, $query);

    header('Location: index.php?action=conducteurs_liste');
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
    <h2>Ajouter un conducteur</h2>
    <form action="index.php?action=conducteurs_add" method="POST">
        <div class="form-group">
            <label for="matricule">Matricule:</label>
            <input type="text" class="form-control" id="matricule" name="matricule" required>
        </div>
        <div class="form-group">
            <label for="nom">Nom:</label>
            <input type="text" class="form-control" id="nom" name="nom" required>
        </div>
        <div class="form-group">
            <label for="prenom">Prénom:</label>
            <input type="text" class="form-control" id="prenom" name="prenom" required>
        </div>
        <div class="form-group">
            <label for="telephone">Téléphone:</label>
            <input type="text" class="form-control" id="telephone" name="telephone" required>
        </div>
        <div class="form-group">
            <label for="type_permis">Type de permis:</label>
            <select class="form-control" id="type_permis" name="type_permis" required>
                <option value="Lourd">Lourd</option>
                <option value="Léger">Léger</option>
            </select>
        </div>
        <button type="submit" class="btn btn-dark">Ajouter</button>
    </form>
</div>


