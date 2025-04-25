<?php
include('../config/database.php');

// Requête pour récupérer les arrêts avec leurs lignes associées
    $query = "SELECT arrets.id, arrets.numero, arrets.nom, 
                    GROUP_CONCAT(lignes.numero SEPARATOR ', ') AS lignes_associees
            FROM arrets 
            LEFT JOIN ligne_arrets ON arrets.id = ligne_arrets.arret_id
            LEFT JOIN lignes ON ligne_arrets.ligne_id = lignes.id
            GROUP BY arrets.id";

$result = mysqli_query($conn, $query);

// 🔴 Vérification de l'exécution de la requête
if (!$result) {
    die("Erreur SQL : " . mysqli_error($conn)); // Affiche l'erreur SQL
}
?>
<style>
    body{
        background: black;
        color: white;
    }
    .table{
        background: black;
        color: white;
    }
</style>

<div class="container">
    <h2>Liste des arrêts</h2>

    <?php if (mysqli_num_rows($result) > 0) { ?>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Numéro</th>
                    <th>Nom</th>
                    <th>Lignes associées</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($arret = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= ($arret['id']) ?></td>
                    <td><?= ($arret['numero']) ?></td>
                    <td><?= ($arret['nom']) ?></td>
                    <td><?= ($arret['lignes_associees'] ?? 'Aucune ligne') ?></td>
                    <td>
                        <a href="index.php?action=arrets_edit?id=<?= $arret['id'] ?>" class="btn btn-dark">Modifier</a>
                        <a href="index.php?action=arrets_delete?id=<?= $arret['id'] ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet arrêt ?')">Supprimer</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } else { ?>
        <p class="alert alert-warning">Aucun arrêt trouvé.</p>
    <?php } ?>

    <a href="index.php?action=arrets_add" class="btn btn-dark">Ajouter un arrêt</a>
</div>


