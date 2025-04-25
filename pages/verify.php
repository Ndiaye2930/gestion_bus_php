<?php
// users/verify.php
include('../config/database.php'); // Connexion à la base de données
include('../utils/mail.php'); // Fonction d'envoi d'email

// Vérification si l'email est passé dans l'URL
if (isset($_GET['email'])) {
    $email = $_GET['email'];

    // Vérification si l'email existe dans la base de données
    $query = "SELECT * FROM users WHERE email = '$email' AND email_verified = 0";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        // L'utilisateur existe, on met à jour son statut
        $updateQuery = "UPDATE users SET email_verified = 1 WHERE email = '$email'";
        if (mysqli_query($conn, $updateQuery)) {
            echo "Votre email a été vérifié avec succès!";
        } else {
            echo "Erreur lors de la vérification de l'email.";
        }
    } else {
        echo "Cet email n'existe pas ou est déjà vérifié.";
    }
} else {
    echo "Aucune adresse email fournie.";
}
?>
