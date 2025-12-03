<?php
// Connexion à la base de données
$host = 'localhost';
$dbname = 'admin';
$username = 'root';
$password = '';
$dsn = "mysql:host=$host;dbname=$dbname";
$options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Vérifier si l'ID du notaire est passé en paramètre
if (isset($_GET['id'])) {
    $id_notaire = $_GET['id'];

    // Récupérer les informations du notaire
    $sql = "SELECT * FROM notaire WHERE id_notaire = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id_notaire]);
    $notaire = $stmt->fetch();

    if (!$notaire) {
        die("Aucun notaire trouvé.");
    }
} else {
    die("ID du notaire non spécifié.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informations du Notaire</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            width: 60%;
            margin: auto;
        }
        .info-box {
            border: 1px solid #ccc;
            padding: 20px;
            margin-top: 20px;
        }
        .info-box h3 {
            margin-top: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Informations du Notaire</h1>
        <div class="info-box">
            <h3><?php echo htmlspecialchars($notaire['nom_prenom_notaire']); ?></h3>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($notaire['email_notaire']); ?></p>
            <p><strong>Téléphone:</strong> <?php echo htmlspecialchars($notaire['telephone_notaire']); ?></p>
            <p><strong>Statut:</strong> <?php echo htmlspecialchars($notaire['statut']); ?></p>

            <h4>Documents :</h4>
            <ul>
                <li><a href="<?php echo $notaire['attestation']; ?>" download>Télécharger Attestation</a></li>
                <li><a href="<?php echo $notaire['identite']; ?>" download>Télécharger Pièce d'identité</a></li>
                <li><a href="<?php echo $notaire['photo_notaire']; ?>" download>Télécharger Photo</a></li>
            </ul>
        </div>
    </div>
</body>
</html>
