<?php
// conducteurs/edit.php
require_once ('../config/database.php');

// Récupérer l'id du conducteur à modifier
$id = $_GET['id'];
$query = "SELECT * FROM conducteurs WHERE id = $id";
$result = mysqli_query($conn, $query);
$conducteur = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $matricule = $_POST['matricule'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $telephone = $_POST['telephone'];
    $type_permis = $_POST['type_permis'];

    // Mettre à jour les informations du conducteur
    $query = "UPDATE conducteurs SET matricule = '$matricule', nom = '$nom', prenom = '$prenom', telephone = '$telephone', type_permis = '$type_permis' WHERE id = $id";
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
    <h2>Modifier un conducteur</h2>
    <form action="index.php?action=conducteurs_edit&&id=<?= $conducteur['id'] ?>" method="POST">
    <input type="hidden" name="id" value="<?= $conducteur['id'] ?>">

        <div class="form-group">
            <label for="matricule">Matricule:</label>
            <input type="text" class="form-control" id="matricule" name="matricule" value="<?= $conducteur['matricule'] ?>" required>
        </div>
        <div class="form-group">
            <label for="nom">Nom:</label>
            <input type="text" class="form-control" id="nom" name="nom" value="<?= $conducteur['nom'] ?>" required>
        </div>
        <div class="form-group">
            <label for="prenom">Prénom:</label>
            <input type="text" class="form-control" id="prenom" name="prenom" value="<?= $conducteur['prenom'] ?>" required>
        </div>
        <div class="form-group">
            <label for="telephone">Téléphone:</label>
            <input type="text" class="form-control" id="telephone" name="telephone" value="<?= $conducteur['telephone'] ?>" required>
        </div>
        <div class="form-group">
            <label for="type_permis">Type de permis:</label>
            <select class="form-control" id="type_permis" name="type_permis" required>
                <option value="Lourd" <?= $conducteur['type_permis'] == 'Lourd' ? 'selected' : '' ?>>Lourd</option>
                <option value="Léger" <?= $conducteur['type_permis'] == 'Léger' ? 'selected' : '' ?>>Léger</option>
            </select>
        </div>
        <button type="submit" class="btn btn-dark">Mettre à jour</button>
    </form>
</div>


