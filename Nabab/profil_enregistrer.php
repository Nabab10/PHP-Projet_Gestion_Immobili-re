<?php
include "connexion.php";

if (isset($_GET["nom"]) && isset($_GET["adresse"]) && isset($_GET["budget"]) && isset($_GET["decrit"])) {
    
    $nom = trim($_GET["nom"]);
    $prenom = trim($_GET["adresse"]);
    $tel = trim($_GET["budget"]);
    $mail = trim($_GET["decrit"]);

    // Vérification si tous les champs sont non vides
    if (!empty($nom) && !empty($prenom) && !empty($tel) && !empty($mail)) {
        $req = mysqli_query($link, "INSERT INTO profil(nom_pren, adresse, bugdet, decrit) VALUES('$nom', '$prenom', '$tel', '$mail')");

        if ($req) {
            header("Location: profil_p1.php"); // Rediriger vers la liste
            exit();
        } else {
            echo "Erreur d'insertion";
        }
    } else {
        echo "Veuillez saisir tous les champs.";
    }
} else {
    echo "Veuillez saisir tous les champs.";
}
?>
