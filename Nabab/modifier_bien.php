<?php
include "connexion.php"; // Connexion à la base de données

$id_bien = isset($_GET['id']) ? intval($_GET['id']) : 0;

$bien = null;
if ($id_bien > 0) {
    $sql = "SELECT * FROM biens WHERE id = $id_bien";
    $result = mysqli_query($link, $sql);

    if (mysqli_num_rows($result) > 0) {
        $bien = mysqli_fetch_assoc($result);
    } else {
        $message = "Aucun bien trouvé avec cet ID.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $nom_prenom = mysqli_real_escape_string($link, $_POST['nom_prenom']);
    $telephone = mysqli_real_escape_string($link, $_POST['telephone']);
    $email = mysqli_real_escape_string($link, $_POST['email']);
    $titre = mysqli_real_escape_string($link, $_POST['titre']);
    $type = mysqli_real_escape_string($link, $_POST['type']);
    $statut = mysqli_real_escape_string($link, $_POST['statut']);
    $superficie = intval($_POST['superficie']);
    $adresse = mysqli_real_escape_string($link, $_POST['adresse']);
    $chambres = intval($_POST['chambres']);
    $salles_de_bain = intval($_POST['salles_de_bain']);
    $prix = floatval($_POST['prix']);
    $description = mysqli_real_escape_string($link, $_POST['description']);

    // Garder l'ancienne image (ne pas la modifier)
    $image = $bien['image']; 

    // Mettre à jour les informations du bien dans la base de données sans toucher à l'image
    $sql_update = "UPDATE biens SET 
        nom_prenom = '$nom_prenom',
        telephone = '$telephone',
        email = '$email',
        titre = '$titre', 
        type = '$type', 
        statut = '$statut', 
        superficie = $superficie, 
        adresse = '$adresse', 
        chambres = $chambres, 
        salles_de_bain = $salles_de_bain, 
        prix = $prix, 
        description = '$description'
        WHERE id = $id_bien";

    if (mysqli_query($link, $sql_update)) {
        header("Location: info_biens.php?id=$id_bien");
        exit;
    } else {
        echo "Erreur lors de la mise à jour.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Nabab</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
    <link rel="icon" href="img/619032.png" type="image/gif" />

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet">
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
   
</head>

<body>
    <div class="container-xxl bg-white p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->

        <!-- Contact Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="text-center mx-auto mb-5">
                    <h1 class="mb-3">Modification du bien</h1>
                </div>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="wow fadeInUp" data-wow-delay="0.5s">
                            <form method="POST">
                                <div class="row g-3">
                                    <!-- Champs du formulaire -->
                                    <div class="col-md-6">
                                        <label>Votre nom et prenom</label>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="nom_prenom" name="nom_prenom" value="<?php echo htmlspecialchars($bien['nom_prenom'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Votre numero de telephone</label>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="telephone" name="telephone" value="<?php echo htmlspecialchars($bien['telephone'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Votre adresse Email</label>
                                        <div class="form-floating">
                                            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($bien['email'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="superficie">Surface de l'appartement</label>
                                        <div class="form-floating">
                                            <input type="number" class="form-control" id="superficie" name="superficie" value="<?php echo htmlspecialchars($bien['superficie'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="type">Type de bien</label>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="type" name="type" value="<?php echo htmlspecialchars($bien['type'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="statut">Statut</label>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="statut" name="statut" value="<?php echo htmlspecialchars($bien['statut'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="titre">Titre du bien</label>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="titre" name="titre" value="<?php echo htmlspecialchars($bien['titre'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="chambres">Chambres</label>
                                        <div class="form-floating">
                                            <input type="number" class="form-control" id="chambres" name="chambres" value="<?php echo htmlspecialchars($bien['chambres'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="salles_de_bain">Salles de bain</label>
                                        <div class="form-floating">
                                            <input type="number" class="form-control" id="salles_de_bain" name="salles_de_bain" value="<?php echo htmlspecialchars($bien['salles_de_bain'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="adresse">Adresse du bien</label>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="adresse" name="adresse" value="<?php echo htmlspecialchars($bien['adresse'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="prix">Prix</label>
                                        <div class="form-floating">
                                            <input type="number" class="form-control" id="prix" name="prix" value="<?php echo htmlspecialchars($bien['prix'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="description">Description</label>
                                        <div class="form-floating">
                                            <textarea class="form-control" name="description" id="description" style="height: 150px"><?php echo htmlspecialchars($bien['description'] ?? ''); ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <button class="btn btn-primary w-100 py-3" type="submit">Mettre à jour</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Contact End -->
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>
