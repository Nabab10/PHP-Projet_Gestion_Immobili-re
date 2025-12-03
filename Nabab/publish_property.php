<?php
// Connexion à la base de données
$conn = new mysqli('localhost', 'root', '', 'admin');

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Récupération des données du formulaire
$nom_prenom = isset($_POST['nom_prenom']) ? $_POST['nom_prenom'] : '';
$telephone = isset($_POST['telephone']) ? $_POST['telephone'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$titre = isset($_POST['titre']) ? $_POST['titre'] : '';
$description = isset($_POST['description']) ? $_POST['description'] : '';
$prix = isset($_POST['prix']) ? $_POST['prix'] : '';
$type = isset($_POST['type']) ? $_POST['type'] : '';
$statut = isset($_POST['statut']) ? $_POST['statut'] : '';
$adresse = isset($_POST['adresse']) ? $_POST['adresse'] : '';
$superficie = isset($_POST['superficie']) ? $_POST['superficie'] : '';
$chambres = isset($_POST['chambres']) ? $_POST['chambres'] : '';
$salles_de_bain = isset($_POST['salles_de_bain']) ? $_POST['salles_de_bain'] : '';

// Initialiser les images et la vidéo
$images = [
    'image' => '',
    'image1' => '',
    'image2' => '',
    'image3' => '',
    'image4' => ''
];
$video = '';

// Vérification et gestion des images
foreach ($images as $key => &$image) {
    if (isset($_FILES[$key]) && $_FILES[$key]['error'] == 0) {
        $fileName = $_FILES[$key]['name'];
        $target = "images/" . basename($fileName);  // Assurez-vous que le répertoire 'images' existe et est accessible

        // Vérification de l'extension de l'image
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $image_extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (in_array($image_extension, $allowed_extensions)) {
            // Déplacer l'image vers le répertoire cible
            if (move_uploaded_file($_FILES[$key]['tmp_name'], $target)) {
                $image = $target; // Mettre à jour le chemin de l'image
            } else {
                die("Erreur lors du téléchargement de l'image: $fileName");
            }
        } else {
            die("Erreur: Le fichier $fileName n'est pas une image valide.");
        }
    }
}

// Gestion de la vidéo
if (isset($_FILES['video']) && $_FILES['video']['error'] == 0) {
    $videoFile = $_FILES['video']['name'];
    $videoTarget = "videos/" . basename($videoFile);

    // Vérification de l'extension de la vidéo
    $allowed_video_extensions = ['mp4', 'avi', 'mov', 'mkv'];
    $video_extension = strtolower(pathinfo($videoFile, PATHINFO_EXTENSION));

    if (in_array($video_extension, $allowed_video_extensions)) {
        // Déplacer la vidéo vers le répertoire cible
        if (move_uploaded_file($_FILES['video']['tmp_name'], $videoTarget)) {
            $video = $videoTarget; // Mettre à jour le chemin de la vidéo
        } else {
            die("Erreur lors du téléchargement de la vidéo: $videoFile");
        }
    } else {
        die("Erreur: Le fichier $videoFile n'est pas une vidéo valide.");
    }
}

// Préparer la requête SQL avec des requêtes préparées pour éviter l'injection SQL
$stmt = $conn->prepare("INSERT INTO biens (nom_prenom, telephone, email, titre, description, prix, type, statut, image, image1, image2, image3, image4, video_bien, adresse, superficie, chambres, salles_de_bain) 
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

if ($stmt === false) {
    die("Erreur de préparation de la requête : " . $conn->error);
}

// Lier les paramètres à la requête préparée
$stmt->bind_param('sssssssssssssiiiss', $nom_prenom, $telephone, $email, $titre, $description, $prix, $type, $statut, 
                 $images['image'], $images['image1'], $images['image2'], $images['image3'], $images['image4'], 
                 $video, $adresse, $superficie, $chambres, $salles_de_bain);

// Exécuter la requête
if ($stmt->execute()) {
    header("Location: vente_p4.php"); // Rediriger vers la page de confirmation ou autre page
    exit();
} else {
    echo "Erreur: " . $stmt->error;
}

// Fermer la connexion
$stmt->close();
$conn->close();
?>
