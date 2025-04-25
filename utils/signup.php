<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php'; // Assurez-vous d'avoir installé PHPMailer via Composer
include '../config/database.php'; // Connexion à la base de données

// Fonction d'envoi de l'email
function sendMail($email, $subject, $message) {
    // Configuration de Mailtrap (ou autre serveur SMTP)
    $mail = new PHPMailer(true);
    
    try {
        // Serveur SMTP de Mailtrap
        $mail->isSMTP();
        $mail->Host = 'smtp.mailtrap.io';
        $mail->SMTPAuth = true;
        $mail->Username = 'c85fa71db04567'; // Remplacer par votre identifiant Mailtrap
        $mail->Password = '5689df02316bdc'; // Remplacer par votre mot de passe Mailtrap
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        
        // Expéditeur et destinataire
        $mail->setFrom('mariemendiaye5@gmail.com', 'Votre Site');
        $mail->addAddress($email); // Destinataire

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $message;

        $mail->send();
    } catch (Exception $e) {
        echo "Erreur lors de l'envoi de l'email : {$mail->ErrorInfo}";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupération des données du formulaire
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Vérification si les mots de passe correspondent
    if ($password !== $confirm_password) {
        echo "Les mots de passe ne correspondent pas.";
        exit;
    }

    // Hashage du mot de passe
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Gestion de l'upload de la photo de profil
    $photo = $_FILES['photo']['name'];
    $target_dir = "../uploads/";
    $target_file = $target_dir . basename($photo);

    // Upload de la photo
    if (!move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
        echo "Erreur lors de l'upload de la photo de profil.";
        exit;
    }

    // Role par défaut "Client" avec id 4
    $role_default = 4;

    // Préparer la requête d'insertion
    $query = "INSERT INTO users (nom, prenom, email, password, photo, id_role) 
            VALUES ('$nom', '$prenom', '$email', '$hashed_password', '$target_file', '$role_default')";

    // Exécuter la requête d'insertion
    if (mysqli_query($conn, $query)) {
        echo "Inscription réussie.";

        // Préparer le message pour l'email
        $subject = 'Confirmation d\'inscription';
        $message = "Bienvenue, $prenom $nom !<br>Votre email : $email<br>Votre mot de passe : $password";

        // Envoyer l'email
        sendMail($email, $subject, $message);
    } else {
        echo "Erreur lors de l'inscription.";
    }
}
?>

<!-- Formulaire d'inscription avec Bootstrap -->
<div class="container mt-5">
    <h2>Inscription</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" placeholder="Nom" required>
        </div>
        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" name="prenom" class="form-control" placeholder="Prénom" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
        </div>
        <div class="mb-3">
            <label for="confirm_password" class="form-label">Confirmer le mot de passe</label>
            <input type="password" name="confirm_password" class="form-control" placeholder="Confirmer le mot de passe" required>
        </div>
        <div class="mb-3">
            <label for="photo" class="form-label">Photo de profil</label>
            <input type="file" name="photo" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">S'inscrire</button>
    </form>
</div>

<!-- Ajouter le script Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
