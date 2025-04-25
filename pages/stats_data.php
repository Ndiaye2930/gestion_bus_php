    <?php
    require_once '../config/database.php'; // Vérifier que ce fichier existe et contient la connexion

    header('Content-Type: application/json');

    // Vérification de la connexion
    if (!$conn) {
        die(json_encode(["error" => "Erreur de connexion : " . mysqli_connect_error()]));
    }

    // Fonction pour exécuter une requête SQL et récupérer les données
    function executeQuery($conn, $query) {
        $result = mysqli_query($conn, $query);
        if (!$result) {
            die(json_encode(["error" => "Erreur SQL : " . mysqli_error($conn)]));
        }
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // 📊 1️⃣ Tickets vendus par mois (tous les mois, même ceux sans ventes)
    $query = "SELECT MONTH(date) AS mois, COALESCE(SUM(nb_tickets_vendus), 0) AS total 
            FROM trajets 
            GROUP BY mois 
            ORDER BY mois";
    $tickets_par_mois = executeQuery($conn, $query);

    // 🥇 2️⃣ Top 5 des bus les plus rentables
    $query = "SELECT b.immatriculation, SUM(t.nb_tickets_vendus * l.tarif) AS revenue 
            FROM trajets t
            JOIN bus b ON t.id_bus = b.id
            JOIN lignes l ON t.id_ligne = l.id
            GROUP BY b.immatriculation 
            ORDER BY revenue DESC 
            LIMIT 5";
    $top_bus = executeQuery($conn, $query);

    // 🚌 3️⃣ Bus disponibles par ligne
    $query = "SELECT l.numero AS nom, COUNT(b.id) AS total 
            FROM bus b 
            JOIN trajets t ON b.id = t.id_bus 
            JOIN lignes l ON t.id_ligne = l.id
            GROUP BY l.numero";
    $bus_par_ligne = executeQuery($conn, $query);

    // 🎟 4️⃣ Nombre de tickets vendus par trajet
    $query = "SELECT id, nb_tickets_vendus AS nombre_tickets_vendus FROM trajets";
    $tickets_par_trajet = executeQuery($conn, $query);

    // 💰 5️⃣ Montant total des tickets vendus par bus et par ligne
    $query = "SELECT l.numero AS ligne, b.immatriculation AS bus, SUM(t.nb_tickets_vendus * l.tarif) AS montant
            FROM trajets t
            JOIN bus b ON t.id_bus = b.id
            JOIN lignes l ON t.id_ligne = l.id
            GROUP BY l.numero, b.immatriculation";
    $revenus_bus_ligne = executeQuery($conn, $query);

    // 🔥 Retour des données en JSON
    echo json_encode([
        "tickets_par_mois" => $tickets_par_mois,
        "top_bus" => $top_bus,
        "bus_par_ligne" => $bus_par_ligne,
        "tickets_par_trajet" => $tickets_par_trajet,
        "revenus_bus_ligne" => $revenus_bus_ligne
    ]);
    ?>
