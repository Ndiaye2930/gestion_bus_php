<?php
session_start();
require_once '../config/database.php'; // Connexion à la base de données

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit();
}

// Vérifier si les données nécessaires ont été envoyées
if (!isset($_POST['id_trajet'], $_POST['nb_tickets']) || empty($_POST['id_trajet']) || empty($_POST['nb_tickets'])) {
    echo "Données invalides.";
    exit();
}

$id_trajet = (int)$_POST['id_trajet']; // Sécuriser en s'assurant que c'est un entier
$nb_tickets = (int)$_POST['nb_tickets'];

$query = "SELECT nb_tickets_disponibles, nb_tickets_vendus FROM trajets WHERE id = $id_trajet";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "Trajet introuvable.";
    exit();
}

$trajet = mysqli_fetch_assoc($result);

if ($trajet['nb_tickets_disponibles'] < $nb_tickets) {
    echo "Pas assez de tickets disponibles.";
    exit();
}

// Mettre à jour le nombre de tickets vendus et disponibles
$nouveau_disponible = $trajet['nb_tickets_disponibles'] - $nb_tickets;
$nouveau_vendu = $trajet['nb_tickets_vendus'] + $nb_tickets;

$update_query = "UPDATE trajets SET nb_tickets_disponibles = $nouveau_disponible, nb_tickets_vendus = $nouveau_vendu WHERE id = $id_trajet";
mysqli_query($conn, $update_query);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation Confirmée</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #333; color: white;">
    <div class="container mt-5 text-center">
        <h2>Réservation Confirmée !</h2>
        <p>Merci pour votre réservation. Vous avez réservé <strong><?php echo $nb_tickets; ?></strong> ticket(s).</p>
        <a href="dashboard2.php" class="btn btn-primary">Retour à l'accueil</a>
    </div>
</body>
</html>
