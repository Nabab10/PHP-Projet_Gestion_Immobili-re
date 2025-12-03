<?php
// Connexion à la base de données
include "connexion.php";

// Vérifier si le formulaire a été soumis avec la méthode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $date_heure = isset($_POST['date_heure']) ? $_POST['date_heure'] : '';
    $message = isset($_POST['message']) ? $_POST['message'] : '';
    $id_bien = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $id_client = 1;  // Remplacez par l'ID réel du client connecté (si applicable)

    // Vérifier que toutes les informations nécessaires sont présentes
    if (!empty($date_heure) && !empty($message) && $id_bien > 0) {
        // Insertion des données dans la table `visite`
        $sql = "INSERT INTO visite (date_heure_visite, message_visite, id, id_client) 
                VALUES (?, ?, ?, ?)";

        if ($stmt = $link->prepare($sql)) {
            // Lier les paramètres et exécuter la requête
            $stmt->bind_param("ssii", $date_heure, $message, $id_bien, $id_client);

            if ($stmt->execute()) {
                header("Location: visite_succes.php"); // Rediriger vers la liste
            exit();
            } else {
                echo "Erreur lors de la planification de la visite: " . $stmt->error;
            }

            // Fermer le statement
            $stmt->close();
        } else {
            echo "Erreur de préparation de la requête.";
        }
    } else {
        echo "Veuillez remplir tous les champs.";
    }

    // Fermer la connexion
    $link->close();
}
?>
