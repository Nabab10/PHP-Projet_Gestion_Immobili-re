<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'Inscription</title>
    <link rel="icon" href="img/619032.png" type="image/gif" />
    <link rel="stylesheet" href="inscrit.css">

    <?php
    include "connexion.php";

    $message = ""; // Variable pour stocker les messages

    if (isset($_GET["nom"]) && isset($_GET["prenom"]) && isset($_GET["email"]) && isset($_GET["password"])) {
        
        $nom = trim($_GET["nom"]);
        $prenom = trim($_GET["prenom"]);
        $mail = trim($_GET["email"]);
        $mot_passe = trim($_GET["password"]);

        // Vérification si tous les champs sont non vides
        if (!empty($nom) && !empty($prenom) && !empty($mail) && !empty($mot_passe)) {
            // Vérification si l'email existe déjà
            $checkEmailQuery = "SELECT * FROM utilisateur WHERE email = '$mail'";
            $result = mysqli_query($link, $checkEmailQuery);
            
            if (mysqli_num_rows($result) > 0) {
                $message = "<div class='error'>Cet email est déjà utilisé. Veuillez en choisir un autre.</div>";
            } else {
                // Insertion des données dans la base
                $req = mysqli_query($link, "INSERT INTO utilisateur(nom, prenom, email, passe) VALUES('$nom', '$prenom', '$mail','$mot_passe')");

                if ($req) {
                    $message = "<div class='success'>Inscription réussie !</div>";
                } else {
                    $message = "<div class='error'>Erreur d'insertion.</div>";
                }
            }
        } else {
            $message = "<div class='error'>Veuillez saisir tous les champs.</div>";
        }
    }
    ?>
</head>
<body>
    <div class="containere">
        <div class="container">
            <form class="login-form" method="GET" action="">
                <h2>Inscription</h2>
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" name="nom" required>
                </div>
                <div class="form-group">
                    <label for="prenom">Prénoms</label>
                    <input type="text" name="prenom" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit">S'inscrire</button>
                <p class="register-link">Voulez-vous vous connecter ? <a href="admin.php">Connectez-vous ici</a></p>
            </form>
            <?php if ($message): ?>
                <div class="message">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
