<?php
include "connexion.php";

$id_bien = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_bien > 0) {
    // Suppression du bien de la base de données
    $sql_delete = "DELETE FROM biens WHERE id = $id_bien";
    if (mysqli_query($link, $sql_delete)) {
        header("Location: vente_p3.php"); // Rediriger vers la page d'accueil après suppression
        exit;
    } else {
        echo "Erreur lors de la suppression.";
    }
} else {
    echo "ID de bien invalide.";
}
?>
