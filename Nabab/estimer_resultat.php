<?php
// Inclure le fichier de connexion à la base de données
include('connexion.php');

// Vérification si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérification si toutes les données nécessaires sont présentes
    if (isset($_POST['typeBien'], $_POST['superficie'], $_POST['etatBien'], $_POST['anneeConstruction'], $_POST['localisation'], $_POST['nbPieces'])) {

        // Récupérer les données du formulaire
        $typeBien = $_POST['typeBien'];
        $superficie = $_POST['superficie'];
        $etatBien = $_POST['etatBien'];
        $anneeConstruction = $_POST['anneeConstruction'];
        $equipements = isset($_POST['equipements']) ? $_POST['equipements'] : [];
        $localisation = $_POST['localisation'];
        $nbPieces = $_POST['nbPieces'];

        // Convertir les équipements en JSON
        $equipementsJson = json_encode($equipements);

        // Préparer la requête SQL pour insérer les données dans la base de données
        $stmt = $link->prepare("INSERT INTO estimation (typeBien, superficie, etatBien, anneeConstruction, localisation, nbPieces, equipements)
                                VALUES (?, ?, ?, ?, ?, ?, ?)");

        // Lier les paramètres
        $stmt->bind_param("sdsdiss", $typeBien, $superficie, $etatBien, $anneeConstruction, $localisation, $nbPieces, $equipementsJson);

        // Exécuter la requête
        if ($stmt->execute()) {
            // Récupérer l'ID du bien inséré
            $last_id = $link->insert_id;

            // Définir les valeurs de base pour l'estimation (en FCFA/m²)
            $prixParM2 = 0;

            // Ajuster les prix par type de bien
            switch ($typeBien) {
                case 'appartement':
                    $prixParM2 = 25000; // Prix pour un appartement
                    break;
                case 'maison':
                    $prixParM2 = 30000; // Prix pour une maison
                    break;
                case 'terrain':
                    $prixParM2 = 15000; // Prix pour un terrain
                    break;
                case 'local_commercial':
                    $prixParM2 = 40000; // Prix pour un local commercial
                    break;
                default:
                    $prixParM2 = 20000; // Prix par défaut
            }

            // Ajuster le prix selon la localisation (Cotonou, Porto-Novo, etc.)
            switch ($localisation) {
                case 'cotonou':
                    $prixParM2 *= 1.5;  // Cotonou est plus cher
                    break;
                case 'porto_novo':
                    $prixParM2 *= 1.2;  // Porto-Novo est légèrement moins cher que Cotonou
                    break;
                case 'rural':
                    $prixParM2 *= 0.8;  // En zones rurales, prix plus bas
                    break;
                default:
                    $prixParM2 *= 1.0;  // Localisation standard
            }

            // Ajuster le prix en fonction du nombre de pièces
            if ($nbPieces > 4) {
                $prixParM2 *= 1.2;  // Plus de pièces, donc prix plus élevé
            } elseif ($nbPieces < 3) {
                $prixParM2 *= 0.9;  // Moins de pièces, donc prix plus bas
            }

            // Ajuster le prix selon l'état du bien
            switch ($etatBien) {
                case 'neuf':
                    $prixParM2 *= 1.2; // 20% plus cher pour un bien neuf
                    break;
                case 'bon_etat':
                    $prixParM2 *= 1.1; // 10% plus cher pour un bien en bon état
                    break;
                case 'a_renover':
                    $prixParM2 *= 0.8; // 20% moins cher pour un bien à rénover
                    break;
                case 'mauvais_etat':
                    $prixParM2 *= 0.6; // 40% moins cher pour un bien en mauvais état
                    break;
            }

            // Estimer la fourchette de prix
            $prixMin = $prixParM2 * $superficie * 0.9;  // 10% en moins pour l'estimation minimale
            $prixMax = $prixParM2 * $superficie * 1.1;  // 10% en plus pour l'estimation maximale

            // Prendre en compte les équipements supplémentaires
            foreach ($equipements as $equipement) {
                switch ($equipement) {
                    case 'piscine':
                        $prixMax += 300000;  // Ajout du coût pour une piscine
                        break;
                    case 'garage':
                        $prixMax += 100000;  // Ajout du coût pour un garage
                        break;
                    case 'terrasse':
                        $prixMax += 50000;   // Ajout du coût pour une terrasse
                        break;
                    case 'jardin':
                        $prixMax += 50000;   // Ajout du coût pour un jardin
                        break;
                }
            }

            // Afficher les résultats
            echo "<h1>Estimation de votre bien</h1>";
            echo "<p>Type de bien : " . ucfirst($typeBien) . "</p>";
            echo "<p>Superficie : $superficie m²</p>";
            echo "<p>État du bien : " . ucfirst(str_replace('_', ' ', $etatBien)) . "</p>";
            echo "<p>Année de construction : $anneeConstruction</p>";
            echo "<p>Nombre de pièces : $nbPieces</p>";
            echo "<p>Localisation : " . ucfirst(str_replace('_', ' ', $localisation)) . "</p>";
            echo "<p>Prix estimé (minimum) : " . number_format($prixMin, 0, ',', ' ') . " FCFA</p>";
            echo "<p>Prix estimé (maximum) : " . number_format($prixMax, 0, ',', ' ') . " FCFA</p>";

            // Optionnellement, vous pouvez aussi afficher l'ID de l'estimation qui a été insérée dans la base de données
            //echo "<p>ID de l'estimation dans la base de données : $last_id</p>";

        } else {
            // Affichage d'une erreur si l'insertion échoue
            echo "Erreur lors de l'insertion dans la base de données : " . $link->error;
        }

        // Fermer la connexion à la base de données
        $link->close();
    } else {
        echo "<p>Veuillez remplir tous les champs nécessaires pour effectuer l'estimation.</p>";
    }
}
?>
