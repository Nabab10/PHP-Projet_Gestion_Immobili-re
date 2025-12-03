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

         <!-- Call to Action Start -->
         <div class="container-xxl py-5">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                    <h1 class="mb-3"  id="message">Important à savoir</h1>
                </div>
            <div class="container">
                <div class="bg-light rounded p-3">
                    <div class="bg-white rounded p-4" style="border: 1px dashed rgba(0, 185, 142, .3)">
                        <div class="row g-5 align-items-center">
                            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                                <div class="ordre">
                                <div class="mb-4">
                                    <h2>Frais Associés à la vente</h2>
                            <h5><i class="fa fa-check text-primary me-3"></i>Frais pour le Notaire</h5>
                            <p>Les notaires perçoivent des honoraires calculés en pourcentage du prix de vente, souvent entre 1% et 5% selon la valeur et la complexité de la transaction.</p>
                            </div>
                            <h5><i class="fa fa-check text-primary me-3"></i>Frais d'enregistrement</h5>
                            <p>L'administration fiscale applique une taxe d'enregistrement correspndant à 5% du prix de vente.</p>
                            <h5><i class="fa fa-check text-primary me-3"></i>Frais de mutation</h5>
                            <p>Pour transférer officiellement le titre foncier au nom de l'acheteur, des frais de mutation s'élève,t à environ 1% à 2% du montant.</p>
                            <h5><i class="fa fa-check text-primary me-3"></i>Frais d'intermédiaires</h5>
                            <p>Les agences facturent généralement une commission équivalente à 3% à 5% du prix de vente.</p>
                                </div>
                            </div>
                            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                                <div class="mb-4">
                                    <h2>Obligations pour l'Acheteur</h2>
                            </div>
                            <p><i class="fa fa-check text-primary me-3"></i>Faites une visite pour evaluer l'état général du bien et verifier qu'il n'y a pas de reparation majeures à effectuer.</p>
                            <p><i class="fa fa-check text-primary me-3"></i>Engager un notaire pour officialiser la transaction. Le notaire s'assure de la légalité de la vente et rédige l'acte de vente.</p>
                            <p><i class="fa fa-check text-primary me-3"></i>Signer le contrat devant le notaire. L'acheteur doit lire attentivement toutes les clauses avant de signer.</p>
                            <p><i class="fa fa-check text-primary me-3"></i>Payer les frais associés (notaire, enregistrement, mutation) sauf si un autre arrangement est conclu.</p>
                            <p><i class="fa fa-check text-primary me-3"></i>Verifier tous les documents et la légalité du bien avant la transaction.</p>
                            <p><i class="fa fa-check text-primary me-3"></i>Le notaire s'occupe d'enregistrer la vente auprès des services fonciers pour transferer officiellement le titre foncier en votre nom (l'acheteur).</p>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Call to Action End -->


        <!-- Call to Action Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="bg-light rounded p-3">
                    <div class="bg-white rounded p-4" style="border: 1px dashed rgba(0, 185, 142, .3)">
                        <div class="row g-5 align-items-center">
                            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                                <img class="img-fluid rounded w-100" src="img/WhatsApp Image 2024-11-12 à 15.58.48_71b0d684.jpg" alt="">
                            </div>
                            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                                <div class="mb-4">
                                    <h4>Découvrez combien de biens sont disponibles autour de vous !</h4>
                                    <form method="POST" action="rechercher_biens.php">
                            <div class="position-relative mx-auto" style="max-width: 400px;">
                                <input class="form-control bg-transparent w-100 py-3 ps-4 pe-5" type="text" name="adresse" placeholder="Adresse de votre bien" required>
                                <button type="submit" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">Rechercher</button>
                            </div>
                        </form>

            <!-- Display Results -->
                        <?php
                            if (isset($_GET['biens_count'])) {
                            echo '<p><h1>' . $_GET['biens_count'] . '</h1> biens sont disponible autour de vous.</p>';
                            }
                        ?>
                        <h6>Accédez à la marketplace ou contactez-vous si vous avez des questions.</h6>
                                </div>
                                <a href="achat_p3.php" class="btn btn-primary py-3 px-4 me-2">Voir la marketplace</a>
                                <a href="contact.php" class="btn btn-dark py-3 px-4">Contactez-nous</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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