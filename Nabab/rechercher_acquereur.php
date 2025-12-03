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
    $sql = "SELECT COUNT(*) AS acquereurs_count FROM profil WHERE adresse LIKE '%$adresse%'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $acquereurs_count = $row['acquereurs_count'];
        
        // Redirection vers la page avec le résultat
        header("Location: vente.php?acquereurs_count=$acquereurs_count");
    } else {
        // Si aucun acquéreur trouvé, redirection avec message
        header("Location: vente.php?acquereurs_count=0");
    }
}

$conn->close();
?>
