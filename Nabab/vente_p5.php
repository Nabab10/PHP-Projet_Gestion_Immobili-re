<!-- vente_p5.php -->
<?php
session_start();

// Vérifier que les informations de la page précédente sont stockées dans la session
if (!isset($_SESSION['nom_prenom'])) {
    header("Location: vente_p2.php"); // Rediriger si les données ne sont pas présentes
    exit();
}

?>

<!-- Formulaire de vente_p5.php -->
<form method="POST" action="publish_property.php" enctype="multipart/form-data">
    <label>Image 1</label>
    <input type="file" name="image1">
    
    <label>Image 2</label>
    <input type="file" name="image2">
    
    <label>Image 3</label>
    <input type="file" name="image3">
    
    <label>Image 4</label>
    <input type="file" name="image4">
    
    <label>Vidéo du bien</label>
    <input type="file" name="video_bien">
    
    <button type="submit">Soumettre</button>
</form>
