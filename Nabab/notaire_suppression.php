<?php
include "connexion.php"; // Assurez-vous que la connexion à la base de données est correcte

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id']) && !empty($_POST['id'])) {
    $id = $_POST['id'];

    // Préparer la requête pour éviter l'injection SQL
    $req = mysqli_prepare($link, "DELETE FROM notaire WHERE id_notaire = ?");
    
    if ($req) {
        // Lier le paramètre à la requête préparée
        mysqli_stmt_bind_param($req, "i", $id); // 'i' pour indiquer que l'ID est un entier

        // Exécuter la requête
        if (mysqli_stmt_execute($req)) {
            header("Location: notaires_approuves.php");
            exit();
        } else {
            echo "Erreur lors de la suppression : " . mysqli_error($link);
        }

        // Fermer la requête préparée
        mysqli_stmt_close($req);
    } else {
        echo "Erreur dans la préparation de la requête.";
    }
} else {
    echo "ID invalide ou manquant.";
}
?>
