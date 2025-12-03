<?php
include "connexion.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $req = mysqli_query($link, "DELETE FROM message WHERE idmessage = '$id'");

    if ($req) {
        header("Location: message.php");
        exit();
    } else {
        echo "Erreur lors de la suppression.";
    }
}
?>
