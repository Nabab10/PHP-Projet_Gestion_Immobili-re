<?php
session_start();

// Connexion à la base de données
$host = 'localhost'; // Remplacez par votre hôte
$db = 'admin'; // Remplacez par votre nom de base de données
$user = 'root'; // Remplacez par votre nom d'utilisateur
$pass = ''; // Remplacez par votre mot de passe

$conn = new mysqli($host, $user, $pass, $db);

// Vérification de la connexion
if ($conn->connect_error) {
    die("Échec de la connexion : " . $conn->connect_error);
}

$error = ""; // Initialiser la variable d'erreur

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Préparer et exécuter la requête pour récupérer l'utilisateur et son statut
    $stmt = $conn->prepare("SELECT * FROM notaire WHERE email_notaire = ? AND passe_notaire = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    // Vérifier si un utilisateur correspondant a été trouvé
    if ($result->num_rows > 0) {
        // Récupérer l'utilisateur
        $user = $result->fetch_assoc();
        $statut = $user['statut']; // Récupérer le statut de la demande

        if ($statut == 'en attente') {
            // Si la demande est en attente
            $error = "Votre demande est en attente d'approbation. Veuillez patienter.";
        } elseif ($statut == 'rejeté') {
            // Si la demande est rejetée
            $error = "Votre demande a été rejetée. Veuillez vérifier vos documents et vous inscrire à nouveau.";
        } else {
            // Si la demande est approuvée
            $_SESSION['email'] = $email; // Sauvegarder l'email dans la session
            header("Location: index.php"); // Rediriger vers la page d'accueil
            exit();
        }
    } else {
        $error = "Email ou mot de passe incorrect.";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de Connexion</title>
    <link rel="icon" href="img/619032.png" type="image/gif" />
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="containere">
        <div class="container">
            <form class="login-form" method="POST" action="">
                <h2>Connexion</h2>
                <div class="form-group">
                    <label for="username">Email</label>
                    <input type="email" id="username" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit">Se connecter</button>
                <p class="register-link">Vous n'avez pas de compte ? <a href="notaire.php">Inscrivez-vous ici</a></p>
            </form>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
