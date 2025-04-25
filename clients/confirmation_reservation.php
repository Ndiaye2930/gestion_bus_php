<?php
session_start();
require_once '../config/database.php'; // Connexion à la base de données

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php"); // Rediriger vers la page de connexion si non connecté
    exit();
}

// Vérifier si l'ID du trajet a été passé en paramètre
if (!isset($_POST['id_trajet']) || empty($_POST['id_trajet'])) {
    echo "Aucun trajet sélectionné.";
    exit();
}

// Récupérer les informations du trajet sélectionné
$id_trajet = $_POST['id_trajet'];

// Récupérer les détails du trajet depuis la base de données avec mysqli_query
$query = "SELECT t.id, t.type, t.date, t.nb_tickets_disponibles, t.nb_tickets_vendus, 
                 b.immatriculation AS bus, 
                 CONCAT(c.nom, ' ', c.prenom) AS conducteur,
                 l.numero AS ligne, l.tarif
          FROM trajets t
          JOIN bus b ON t.id_bus = b.id
          JOIN conducteurs c ON t.id_conducteur = c.id
          JOIN lignes l ON t.id_ligne = l.id
          WHERE t.id = $id_trajet"; // Ne pas oublier de filtrer les données pour éviter les injections SQL

$result = mysqli_query($conn, $query);

// Vérifier si le trajet existe
if (mysqli_num_rows($result) == 0) {
    echo "Le trajet sélectionné n'existe pas.";
    exit();
}

$trajet = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de Réservation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .payment-logo {
            width: 100px;
            margin-right: 20px;
        }
        .payment-options {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
        }
    </style>
</head>
<body style="background-color: #333; color: white;">
    <div class="container mt-5">
        <h2 class="text-center mb-4">Confirmation de Réservation</h2>

        <div class="card text-white bg-dark mb-3">
            <div class="card-header">Détails du Trajet</div>
            <div class="card-body">
                <h5 class="card-title">Trajet : <?php echo $trajet['type']; ?> - <?php echo $trajet['date']; ?></h5>
                <p><strong>Bus :</strong> <?php echo $trajet['bus']; ?></p>
                <p><strong>Conducteur :</strong> <?php echo $trajet['conducteur']; ?></p>
                <p><strong>Ligne :</strong> <?php echo $trajet['ligne']; ?></p>
                <p><strong>Tarif :</strong> <?php echo $trajet['tarif']; ?> FCFA</p>
                <p><strong>Tickets Disponibles :</strong> <?php echo $trajet['nb_tickets_disponibles']; ?></p>
                <p><strong>Tickets Vendus :</strong> <?php echo $trajet['nb_tickets_vendus']; ?></p>
            </div>
        </div>

        <!-- Choix du mode de paiement -->
        <div class="payment-options">
            <div>
                <label for="wave" class="form-label">Payer avec Wave</label><br>
                <img src="../assets/images/wave.png" alt="Logo Wave" class="payment-logo">
            </div>
            <div>
                <label for="orange-money" class="form-label">Payer avec Orange Money</label><br>
                <img src="../assets/images/orange-money.png" alt="Logo Orange Money" class="payment-logo">
            </div>
        </div>

        <!-- Formulaire de confirmation de réservation -->
        <form method="POST" action="merci.php">
            <input type="hidden" name="id_trajet" value="<?php echo $trajet['id']; ?>">
            <input type="hidden" name="type_trajet" value="<?php echo $type_trajet; ?>">

            <div class="mb-3">
                <label for="nb_tickets" class="form-label">Nombre de Tickets</label>
                <input type="number" class="form-control" id="nb_tickets" name="nb_tickets" min="1" max="<?php echo $trajet['nb_tickets_disponibles']; ?>" required>
                <small class="form-text text-muted">Vous pouvez réserver jusqu'à <?php echo $trajet['nb_tickets_disponibles']; ?> tickets.</small>
            </div>

            <button type="submit" class="btn btn-success">Confirmer la Réservation</button>
        </form>

        <!-- Bouton pour télécharger le ticket PDF -->
        <button id="downloadTicket" class="btn btn-info mt-3">Télécharger le Ticket (PDF)</button>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script>
        document.getElementById("downloadTicket").addEventListener("click", function() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();

            // Récupérer les informations du trajet
            const trajetDetails = <?php echo json_encode($trajet); ?>;
            const typeTrajet = "<?php echo $type_trajet; ?>";
            const nbTickets = document.getElementById("nb_tickets").value;

            // Ajouter le titre
            doc.setFont("helvetica", "bold");
            doc.setFontSize(16);
            doc.text("Ticket de Réservation", 70, 20);

            // Ajouter les détails du trajet
            doc.setFont("helvetica", "normal");
            doc.setFontSize(12);
            doc.text("Trajet : " + trajetDetails.type, 20, 40);
            doc.text("Date : " + trajetDetails.date, 20, 50);
            doc.text("Bus : " + trajetDetails.bus, 20, 60);
            doc.text("Conducteur : " + trajetDetails.conducteur, 20, 70);
            doc.text("Ligne : " + trajetDetails.ligne, 20, 80);
            doc.text("Tarif : " + trajetDetails.tarif + " FCFA", 20, 90);
            doc.text("Type de Trajet : " + typeTrajet, 20, 100);
            doc.text("Nombre de Tickets : " + nbTickets, 20, 110);
            doc.text("Tickets Disponibles : " + trajetDetails.nb_tickets_disponibles, 20, 120);

            // Générer et télécharger le PDF
            doc.save("ticket_reservation.pdf");
        });
    </script>

</body>
</html>
