<?php
// utils/mail.php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php'; // Assurez-vous d'avoir installé PHPMailer via Composer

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
        $mail->Body = $message;
        
        $mail->send();
        return true; // Renvoie true si l'email a été envoyé
    } catch (Exception $e) {
        return "Le message n'a pas pu être envoyé. Erreur : {$mail->ErrorInfo}"; // Renvoie un message d'erreur
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $subject = "Test Email";
    $message = "Bienvenue, $prenom $nom !<br>Votre email : $email<br>Votre mot de passe : $password";;

    $result = sendMail($email, $subject, $message);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Envoi d'email - Test</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center">
                    <h2>Test d'envoi d'email</h2>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-group">
                            <label for="email">Email :</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Envoyer l'email</button>
                    </form>
                    <?php if (isset($result)) : ?>
                        <div class="mt-3">
                            <?php if ($result === true) : ?>
                                <div class="alert alert-success" role="alert">
                                    L'email a été envoyé avec succès !
                                </div>
                            <?php else : ?>
                                <div class="alert alert-danger" role="alert">
                                    <?php echo $result; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
