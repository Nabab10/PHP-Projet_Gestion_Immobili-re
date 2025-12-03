<?php
// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "admin";

$conn = new mysqli($servername, $username, $password, $dbname);

// Vérification de la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Récupération de l'adresse soumise via le formulaire
if (isset($_POST['adresse'])) {
    $adresse = $conn->real_escape_string($_POST['adresse']);

    // Requête SQL pour compter les acquéreurs intéressés par cette adresse
    $sql = "SELECT COUNT(*) AS biens_count FROM biens WHERE adresse LIKE '%$adresse%' AND statut='A Vendre'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $biens_count = $row['biens_count'];
        
        // Redirection vers la page avec le résultat
        header("Location: achat_p1.php?biens_count=$biens_count");
    } else {
        // Si aucun acquéreur trouvé, redirection avec message
        header("Location: achat_p1.php?biens_count=0");
    }
}

$conn->close();
?>
