<?php
include "connexion.php"; // Connexion à la base de données

// Récupérer l'ID du bien depuis l'URL
$id_bien = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Si l'ID est valide, effectuer la requête pour récupérer les informations du bien
if ($id_bien > 0) {
    $sql = "SELECT * FROM biens WHERE id = $id_bien";
    $result = mysqli_query($link, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        $bien = mysqli_fetch_assoc($result);
    } else {
        $message = "Aucun bien trouvé avec cet ID.";
    }
} else {
    $message = "ID de bien invalide.";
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
    <link rel="stylesheet" href="info.css">
    <link rel="stylesheet" href="b.css">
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

        <!-- Navbar Start -->
        <div class="container-fluid nav-bar bg-transparent">
            <nav class="navbar navbar-expand-lg bg-white navbar-light py-0 px-4">
                <a href="index.php" class="navbar-brand d-flex align-items-center text-center">
                    <div class="icon p-2 me-2">
                        <img class="img-fluid" src="img/icon-deal.png" alt="Icon" style="width: 30px; height: 30px;">
                    </div>
                    <h1 class="m-0 text-primary">Nabab</h1>
                </a>
                <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto">
                        <a href="index.php" class="nav-item nav-link active">Accueil</a>
                        <a href="propos.php" class="nav-item nav-link">A propos</a>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Vendre</a>
                            <div class="dropdown-menu rounded-0 m-0">
                                <a href="vente.php" class="dropdown-item">Vendre mon bien</a>
                                <a href="estimer.php" class="dropdown-item">Estimer un bien</a>
                            </div>
                        </div>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Acheter</a>
                            <div class="dropdown-menu rounded-0 m-0">
                                <a href="achat.php" class="dropdown-item">Acheter un bien</a>
                                <a href="visite_simplifie.php" class="dropdown-item">Visite simplifiée</a>
                                <a href="profil.php" class="dropdown-item">Créer mon profit d'acquéreur</a>
                            </div>
                        </div>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Louer</a>
                            <div class="dropdown-menu rounded-0 m-0">
                                <a href="Louer.php" class="dropdown-item">Louer un bien</a>
                                <a href="visite_louer.php" class="dropdown-item">Visite simplifiée</a>
                            </div>
                        </div>
                        <a href="notaires_page.php" class="nav-item nav-link">Notaires</a>
                        <a href="contact.php" class="nav-item nav-link">Contact</a>
                    </div>
                    <a href="choix.php" class="btn btn-primary px-3 d-none d-lg-flex">Connexion</a>
                </div>
            </nav>
        </div>
        <!-- Navbar End -->


        <!-- About Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                        <div class="about-img position-relative overflow-hidden p-5 pe-0">
                            <?php if (isset($bien)) { ?>
                                <img class="img-fluid w-100" src="<?php echo htmlspecialchars($bien['image']); ?>" alt="Bien Image">
                            <?php } ?>
                        </div>
                    </div>
                    <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                        
                        <?php if (isset($bien)) { ?>
                            <div class="info-section">
            <h2>À LOUER</h2>
            <h3>Maison <?php echo htmlspecialchars($bien['chambres']); ?> pièces</h3>
            <div class="info">
            <p><h6>Localisation :</h6> <?php echo htmlspecialchars($bien['adresse']); ?></p>
            </div>
            <div class="info">
            <p><h6>Surface :</h6><?php echo htmlspecialchars($bien['superficie']); ?> m²</p>
            </div>
            <h2 class="pric"><?php echo  number_format($bien['prix'], 2); ?> €</h2>
            <p class="price"></p>
            <div class="contact">
                <p>Contactez-nous pour plus de renseignements</p>
                <p><strong>Votre interlocuteur :</strong> <h5><?php echo htmlspecialchars($bien['nom_prenom']); ?></h5></p>
                <div class="contact-info">
                    <a href="tel:0630769383" class="button"><i class="fa fa-phone-alt me-2"></i><?php echo htmlspecialchars($bien['telephone']); ?></a>
                    <a href="<?php echo htmlspecialchars($bien['email']); ?>" class="button"><i class="fa fa-calendar-alt me-2"></i>Contacter par mail</a>
                </div>
            </div>
        </div>
        
                       </div>
                       <div class="inform">
                       <div class="info">
                       <h6><i class="fa fa-check text-primary me-3"></i>Nombre de chambres : </h6>
                        <p class="mb-4"> <?php echo htmlspecialchars($bien['chambres']); ?> Chambres</p>
                       </div>
                       <div class="info">
                       <h6><i class="fa fa-check text-primary me-3"></i>Nombre de salles de bain : </h6>
                        <p class="mb-4"> <?php echo htmlspecialchars($bien['salles_de_bain']); ?> Salles</p>
                       </div>
                       <div class="">
                       <h6><i class="fa fa-check text-primary me-3"></i>Description :</h6>
                        <p class="mb-4"><?php echo htmlspecialchars($bien['description']); ?></p>
                       </div>
                       <div class="row g-5 align-items-center">
                            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                                <h4>Ce bien vous intéresse ?</h4>
                                <p>Contactez notre expert pour en savoir plus.</p>
                            </div>
                            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                            <a class="btn btn-primary py-3 px-5 mt-3" href="reserver_biens.php">Contactez-nous</a>
                                
                            </div>
                        </div>

                       </div>
                    </div>
                    
                   
                    
                </div>
            </div>
            <marquee behavior="" direction="left"><h4 class="mmpp">Quelques images du bien</h4></marquee>
            <div class="row g-4">
                    <!-- Image 1 -->
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="team-item rounded overflow-hidden">
                            <img class="img-fluid" src="<?php echo htmlspecialchars($bien['image1']); ?>" alt="Image 1">
                        </div>
                    </div>
                    <!-- Image 2 -->
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="team-item rounded overflow-hidden">
                            <img class="img-fluid" src="<?php echo htmlspecialchars($bien['image2']); ?>" alt="Image 2">
                        </div>
                    </div>
                    <!-- Image 3 -->
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="team-item rounded overflow-hidden">
                            <img class="img-fluid" src="<?php echo htmlspecialchars($bien['image3']); ?>" alt="Image 3">
                        </div>
                    </div>
                    <!-- Image 4 -->
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                        <div class="team-item rounded overflow-hidden">
                            <img class="img-fluid" src="<?php echo htmlspecialchars($bien['image4']); ?>" alt="Image 4">
                        </div>
                    </div>
                </div>
        </div>
        
         <!-- Bien Detail Start -->
         

                
        <?php } else { ?>
                            <p><?php echo $message; ?></p>
                    <?php } ?>
        <!-- About End -->
        
        <!-- Call to Action End -->

        
        

        <!-- Footer Start -->
        <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-lg-3 col-md-6">
                        <h5 class="text-white mb-4">Prenez contact</h5>
                        <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>123 Street, New York, USA</p>
                        <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+229 57918646</p>
                        <p class="mb-2"><i class="fa fa-envelope me-3"></i>gilleszinsou529@gmail.com</p>
                        <div class="d-flex pt-2">
                            <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-youtube"></i></a>
                            <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h5 class="text-white mb-4">Quick Links</h5>
                        <a class="btn btn-link text-white-50" href="">About Us</a>
                        <a class="btn btn-link text-white-50" href="">À propos de nous</a>
                        <a class="btn btn-link text-white-50" href="">Nos Services</a>
                        <a class="btn btn-link text-white-50" href="">Politique de confidentialité</a>
                        <a class="btn btn-link text-white-50" href="">Termes et conditions</a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h5 class="text-white mb-4">Galerie photo</h5>
                        <div class="row g-2 pt-2">
                            <div class="col-4">
                                <img class="img-fluid rounded bg-light p-1" src="img/property-1.jpg" alt="">
                            </div>
                            <div class="col-4">
                                <img class="img-fluid rounded bg-light p-1" src="img/property-2.jpg" alt="">
                            </div>
                            <div class="col-4">
                                <img class="img-fluid rounded bg-light p-1" src="img/property-3.jpg" alt="">
                            </div>
                            <div class="col-4">
                                <img class="img-fluid rounded bg-light p-1" src="img/property-4.jpg" alt="">
                            </div>
                            <div class="col-4">
                                <img class="img-fluid rounded bg-light p-1" src="img/property-5.jpg" alt="">
                            </div>
                            <div class="col-4">
                                <img class="img-fluid rounded bg-light p-1" src="img/property-6.jpg" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h5 class="text-white mb-4">Newsletter</h5>
                        <p>Votre adresse email ici !</p>
                        <div class="position-relative mx-auto" style="max-width: 400px;">
                            <input class="form-control bg-transparent w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email">
                            <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">S'inscrire</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="copyright">
                    <div class="row">
                        <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                            <p>© 2024 Copyright © Nabab Sarl | Tous droits réservés |Gilles Gilson ZINSOU</p>
                        </div>
                        <div class="col-md-6 text-center text-md-end">
                            <div class="footer-menu">
                                <a href="">Home</a>
                                <a href="">Cookies</a>
                                <a href="">Help</a>
                                <a href="">FQAs</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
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