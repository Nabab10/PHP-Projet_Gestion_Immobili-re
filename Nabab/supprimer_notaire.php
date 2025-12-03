<?php
include "connexion.php";

$notaire = isset($_GET['id_notaire']) ? intval($_GET['id_notaire']) : 0;

if ($notaire > 0) {
    // Suppression du bien de la base de données
    $sql_delete = "DELETE FROM notaire WHERE id_notaire = $notaire";
    if (mysqli_query($link, $sql_delete)) {
        header("Location: nos_notaires.php"); // Rediriger vers la page d'accueil après suppression
        exit;
    } else {
        echo "Erreur lors de la suppression.";
    }
} else {
    echo "ID de bien invalide.";
}
?>
