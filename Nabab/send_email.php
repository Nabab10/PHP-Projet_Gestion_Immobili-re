<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $recipient = filter_var($_POST['recipient'], FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);
    $headers = "From: gilleszinsou529@gmail.com";

    if (mail($recipient, $subject, $message, $headers)) {
        echo "Email envoyé avec succès à $recipient.";
    } else {
        echo "Échec de l'envoi de l'email.";
    }
}
?>