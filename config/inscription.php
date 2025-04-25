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
    <h2 class="text-center">S'inscrire</h2>
    <form method="POST" enctype="multipart/form-data" class="mt-4">
        <!-- Prénom -->
        <div class="form-group">
            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" class="form-control" required>
        </div>

        <!-- Email -->
        <div class="form-group mt-3">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" class="form-control" required>
        </div>

        <!-- Mot de passe -->
        <div class="form-group mt-3">
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>

        <!-- Photo de profil -->
        <div class="form-group mt-3">
            <label for="photo">Photo de profil :</label>
            <input type="file" id="photo" name="photo" class="form-control-file" required>
        </div>

        <!-- Bouton d'inscription -->
        <button type="submit" class="btn btn-primary mt-4 w-100">S'inscrire</button>
    </form>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>