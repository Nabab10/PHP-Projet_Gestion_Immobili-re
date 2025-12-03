<?php
// Connexion à la base de données (à adapter avec vos informations de connexion)
$host = 'localhost'; // Hôte de la base de données
$db = 'admin'; // Nom de la base de données
$user = 'root'; // Nom d'utilisateur
$pass = ''; // Mot de passe

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
    exit;
}

// Vérifier si l'adresse est passée dans l'URL
$address = isset($_GET['address']) ? $_GET['address'] : '';

// Récupérer le nombre d'acquéreurs intéressés par l'adresse
if ($address) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM profil WHERE adresse = :address");
    $stmt->execute(['address' => $address]);
    $number_of_buyers = $stmt->fetchColumn();
} else {
    $number_of_buyers = 0;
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


        <!-- Contact Start -->
        <div class="container-xxl py-5">
            <div class="container">
            <div class="text-center mx-auto mb-5">
                <h1 class="mb-3">Informations sur mon bien</h1>
                <?php if ($number_of_buyers > 0): ?>
                    <h6>Déjà <?= $number_of_buyers ?> acquéreurs sont intéressés dans votre quartier !</h6>
                    <p>Ces acquéreurs qualifiés par Nabab sont à la recherche de biens autour de votre adresse. Une belle opportunité !</p>
                <?php else: ?>
                    <p>Aucun acquéreur n'est interessé dans votre quartier pour le moment</p>
                <?php endif; ?>
            </div>
                <div class="row g-4">
                    <div class="col-md-6 wow fadeInUp" data-wow-delay="0.1s">

                    </div>
                    <div class="lol">
                    <div class="col-md-6">
                        <div class="wow fadeInUp" data-wow-delay="0.5s">
                            <form action="publish_property.php" method="POST" enctype="multipart/form-data">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <Label>Votre nom et prenom</Label>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="nom_prenom" name="nom_prenom" placeholder="Où souhaitez-vous habiter ?">
                                            <label for="nom_prenom">Nom et Prenom</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <Label>Votre numero de telephone</Label>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="telephone" name="telephone" placeholder="Où souhaitez-vous habiter ?">
                                            <label for="telephone">+229 57918646</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <Label>Votre adresse Email</Label>
                                        <div class="form-floating">
                                            <input type="email" class="form-control" id="email" name="email" placeholder="Où souhaitez-vous habiter ?">
                                            <label for="email">gilleszinsou528@gmail.com</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="">Surface de l'appartement</label>
                                        <div class="form-floating">
                                            <input type="number" class="form-control" id="superficie" name="superficie" placeholder="Nom et Prenom">
                                            <label for="superficie">Ex: 34211</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <Label>Type de bien</Label>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="type" name="type" placeholder="Où souhaitez-vous habiter ?">
                                            <label for="type">Ex: Villa ou Appartement ou...</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <Label>Statut</Label>
                                        <div class="form-floating">
                                            <select class="form-control" id="statut" name="statut">
                                                <option>A Vendre</option>
                                                <option>A Louer</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <Label>Titre du bien</Label>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="titre" name="titre" placeholder="Où souhaitez-vous habiter ?">
                                            <label for="titre">Ex: Maison Urbaine Gilden à Vendre</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <Label>Chambres</Label>
                                        <div class="form-floating">
                                            <input type="number" class="form-control" id="chambres" name="chambres" placeholder="Où souhaitez-vous habiter ?">
                                            <label for="chambres">Nombre de chambres</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="">Salles de bain</label>
                                        <div class="form-floating">
                                            <input type="number" class="form-control" id="salles_de_bain" name="salles_de_bain" placeholder="Votre Budget">
                                            <label for="salles_de_bain">Nombre de salles de bain</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="">Adresse du bien</label>
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="adresse" name="adresse" placeholder="Votre Budget">
                                            <label for="adresse">Ex: 13 rue Louis Néel, 59260 Lezennes</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="">Photo du bien</label>
                                        <div class="form-floating">
                                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                            <label for="image">Une photo de votre bien</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="">Prix</label>
                                        <div class="form-floating">
                                            <input type="number" class="form-control" name="prix" placeholder="Votre Budget">
                                            <label for="prix">Le prix auquel vous souhaitez vendre le bien (en Euro)</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="">Description</label>
                                        <div class="form-floating">
                                            <textarea class="form-control" name="description" placeholder="Leave a message here" id="message" style="height: 150px"></textarea>
                                            <label for="description">Décrivez le bien...</label>
                                        </div>
                                    </div>
                                    <h4>Informations supplémentaires</h4>
                                    <p>Ajoutez des photos montrant l'etat du bien</p>
                                    <div class="col-12">
                                        <label for="">Première image</label>
                                        <div class="form-floating">
                                            <input type="file" class="form-control" id="image1" name="image1" placeholder="Votre Budget">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="">Deuxième image</label>
                                        <div class="form-floating">
                                            <input type="file" class="form-control" id="image2" name="image2" placeholder="Votre Budget">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="">Troisième image</label>
                                        <div class="form-floating">
                                            <input type="file" class="form-control" id="image3" name="image3" placeholder="Votre Budget">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="">Quatrième image</label>
                                        <div class="form-floating">
                                            <input type="file" class="form-control" id="image4" name="image4" placeholder="Votre Budget">
                                        </div>
                                    </div>
                                    <h6>Une vidéo montrant tout le bien</h6>
                                    <div class="col-12">
                                        <label for="">Vidéo du bien</label>
                                        <div class="form-floating">
                                            <input type="file" class="form-control" name="video">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button class="btn btn-primary w-100 py-3" type="submit">SUIVANT</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Contact End -->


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