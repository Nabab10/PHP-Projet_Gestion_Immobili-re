<?php
// Configuration de la connexion à la base de données
$host = 'localhost';
$dbname = 'admin';
$username = 'root';
$password = '';
$dsn = "mysql:host=$host;dbname=$dbname";
$options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];

$message = ""; // Variable pour stocker les messages

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Traitement du formulaire lorsque soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données du formulaire
    $nom_prenom = $_POST['nom_prenom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $password = $_POST['password'];

    // Vérifier si l'email existe déjà dans la base de données
    $sqlCheck = "SELECT * FROM notaire WHERE email_notaire = :email";
    $stmtCheck = $pdo->prepare($sqlCheck);
    $stmtCheck->execute([':email' => $email]);
    if ($stmtCheck->rowCount() > 0) {
        $message = "<div class='error'>Cet email est déjà utilisé. Veuillez en choisir un autre.</div>";
    } else {
        // Gestion des fichiers uploadés
        $attestation = $_FILES['attestation'];
        $identite = $_FILES['identite'];
        $photo = $_FILES['photo'];

        // Validation et gestion des fichiers
        $attestationPath = 'uploads/' . basename($attestation['name']);
        $identitePath = 'uploads/' . basename($identite['name']);
        $photoPath = 'uploads/' . basename($photo['name']);

        // Déplacer les fichiers téléchargés vers le dossier "uploads"
        if (!move_uploaded_file($attestation['tmp_name'], $attestationPath) ||
            !move_uploaded_file($identite['tmp_name'], $identitePath) ||
            !move_uploaded_file($photo['tmp_name'], $photoPath)) {
            $message = "<div class='error'>Erreur lors du téléchargement des fichiers.</div>";
        } else {
            // Insertion dans la table "notaire" avec le statut "en attente"
            $sql = "INSERT INTO notaire (nom_prenom_notaire, email_notaire, telephone_notaire, attestation, identite, photo_notaire, passe_notaire, statut)
                    VALUES (:nom_prenom, :email, :telephone, :attestation, :identite, :photo, :password, 'en attente')";

            $stmt = $pdo->prepare($sql);

            // Exécution de la requête avec les données
            if ($stmt->execute([
                ':nom_prenom' => $nom_prenom,
                ':email' => $email,
                ':telephone' => $telephone,
                ':attestation' => $attestationPath,
                ':identite' => $identitePath,
                ':photo' => $photoPath,
                ':password' => $password
            ])) {
                $message = "<div class='success'>Votre demande est en cours de validation.</div>";
            } else {
                $message = "<div class='error'>Erreur lors de l'inscription.</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'Inscription</title>
    <link rel="icon" href="img/619032.png" type="image/gif" />
    <link rel="stylesheet" href="notaire.css">
</head>
<body>
    <div class="containere">
        <div class="container">
            <form class="login-form" method="POST" action="" enctype="multipart/form-data">
                <h2>Inscription Notaire</h2>
                <div class="form-group">
                    <label for="nom_prenom">Nom et Prénom</label>
                    <input type="text" name="nom_prenom" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="telephone">Téléphone</label>
                    <input type="text" name="telephone" required>
                </div>
                <div class="form-group">
                    <label for="attestation">Attestation ou licence officielle</label>
                    <input type="file" name="attestation" required>
                </div>
                <div class="form-group">
                    <label for="identite">Pièce d'identité</label>
                    <input type="file" name="identite" required>
                </div>
                <div class="form-group">
                    <label for="photo">Photo professionnelle</label>
                    <input type="file" name="photo" required>
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit">S'inscrire</button>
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
