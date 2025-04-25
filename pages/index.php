<?php
session_start();
require_once '../config/database.php';  // Connexion à la base de données
require_once '../includes/navbar.php';  // En-tête

// Vérification de la session et de l'action
if (isset($_SESSION['role'])) { // Vérifie si l'utilisateur est connecté en fonction de la session
    // Récupération de l'action demandée
    $action = isset($_GET['action']) ? $_GET['action'] : 'dashboard';

    // Inclusion des pages selon l'action
    switch ($action) {
        case 'dashboard':
            require_once '../pages/dashboard.php';
            break;
        case 'bus_liste':
            require_once '../bus/liste.php';
            break;
        case 'bus_add':
            require_once '../bus/add.php';
            break;
        case 'bus_edit':
            require_once '../bus/edit.php';
            break;   
        case 'bus_delete':
            require_once '../bus/delete.php';
            break;      
        case 'conducteurs_liste':
            require_once '../conducteurs/liste.php';
            break;
        case 'conducteurs_add':
            require_once '../conducteurs/add.php';
            break;
        case 'conducteurs_edit':
            require_once '../conducteurs/edit.php';
            break;
        case 'conducteurs_delete':
                require_once '../conducteurs/delete.php';
                break;
        case 'lignes_liste':
            require_once '../lignes/liste.php';
            break;
            case 'lignes_add':
                require_once '../lignes/add.php';
                break;
        case 'lignes_edit':
            require_once '../lignes/edit.php';
            break;
        case 'lignes_delete':
            require_once '../lignes/delete.php';
            break;
        case 'trajets_liste':
            require_once '../trajets/liste_trajet.php';
            break;
        case 'trajets_planifier':
            require_once '../trajets/planifier_trajet.php';
            break;
        case 'trajets_valider':
                require_once '../trajets/valider_trajets.php';
                break;
        case 'arrets_liste':
            require_once '../arrets/liste.php';
            break;
        case 'arrets_add':
            require_once '../arrets/add.php';
            break;
        case 'arrets_edit':
            require_once '../arrets/edit.php';
            break;
        case 'arrets_delete':
            require_once '../arrets/delete.php';
            break;
        case 'stats':
            require_once '../pages/statistiques.php'; // Exemple de stats
            break;
        case 'stations_liste':
            require_once '../stations/liste.php';
            break;
        case 'stations_add':
            require_once '../stations/add.php';
            break;
        case 'stations_edit':
            require_once '../stations/edit.php';
            break;
        case 'stations_delete':
            require_once '../stations/delete.php';
            break;
        default:
        require_once '../pages/dashboard.php'; // Page par défaut
            break;
    }
} else {
    // Si l'utilisateur n'est pas connecté, redirection vers la page de connexion
    header("Location: login.php");
    exit();
}

require_once '../includes/footer.php'; // Pied de page
?>
