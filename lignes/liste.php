<?php
// lignes/liste.php
include('../config/database.php');

// Récupérer toutes les lignes
$query = "SELECT * FROM lignes";
$result = mysqli_query($conn, $query);

if (!$result) {
    // Si la requête échoue, afficher l'erreur
    die("Erreur de récupération des lignes : " . mysqli_error($conn));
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
    <h2>Liste des lignes</h2>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Numéro</th>
                <th>Nombre de kilomètres</th>
                <th>Tarif</th>
                <th>Arrêts Associés</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($ligne = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $ligne['id'] ?></td>
                <td><?= $ligne['numero'] ?></td>
                <td><?= $ligne['nombre_km'] ?></td>
                <td><?= $ligne['tarif'] ?> CFA</td>
                <td>
                    <?php
                    // Récupérer les arrêts associés à la ligne
                    $ligne_id = $ligne['id'];
                    $query_arrets = "SELECT arret_id FROM ligne_arrets INNER JOIN arret_id ON ligne_arrets.arret_id = arrets.id WHERE ligne_arrets.ligne_id = $ligne_id";
                    $result_arrets = mysqli_query($conn, $query_arrets);

                    if ($result_arrets && mysqli_num_rows($result_arrets) > 0) {
                        // Afficher les arrêts associés à la ligne
                        $arrets = [];
                        while ($arret = mysqli_fetch_assoc($result_arrets)) {
                            $arrets[] = $arret['arret_id'];
                        }
                        echo implode(', ', $arrets);  // Afficher les arrêts séparés par une virgule
                    } else {
                        echo "Aucun arrêt associé";
                    }
                    ?>
                </td>
                <td>
                    <a href="index.php?action=lignes_edit&id=<?= $ligne['id'] ?>" class="btn btn-dark">Modifier</a>
                    <a href="index.php?action=lignes_delete&id=<?= $ligne['id'] ?>" class="btn btn-danger">Supprimer</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <a href="index.php?action=lignes_add" class="btn btn-dark">Ajouter une ligne</a>
</div>


