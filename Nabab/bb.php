<?php
// estimation.php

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
    } else {
        echo "<p>Veuillez remplir tous les champs nécessaires pour effectuer l'estimation.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estimation de Bien Immobilier</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Formulaire d'Estimation de Bien Immobilier</h1>
        <form action="" method="post">
            <div class="form-group">
                <label for="typeBien">Type de bien :</label>
                <select id="typeBien" name="typeBien" required>
                    <option value="appartement">Appartement</option>
                    <option value="maison">Maison</option>
                    <option value="terrain">Terrain</option>
                    <option value="local_commercial">Local commercial</option>
                    <option value="autre">Autre</option>
                </select>
            </div>

            <div class="form-group">
                <label for="superficie">Superficie (en m²) :</label>
                <input type="number" id="superficie" name="superficie" required min="1">
            </div>

            <div class="form-group">
                <label for="etatBien">État du bien :</label>
                <select id="etatBien" name="etatBien" required>
                    <option value="neuf">Neuf</option>
                    <option value="bon_etat">Bon état</option>
                    <option value="a_renover">À rénover</option>
                    <option value="mauvais_etat">Mauvais état</option>
                </select>
            </div>

            <div class="form-group">
                <label for="anneeConstruction">Année de construction :</label>
                <input type="number" id="anneeConstruction" name="anneeConstruction" required min="1900" max="2024">
            </div>

            <div class="form-group">
                <label for="nbPieces">Nombre de pièces :</label>
                <input type="number" id="nbPieces" name="nbPieces" required min="1">
            </div>

            <div class="form-group">
                <label for="localisation">Localisation :</label>
                <select id="localisation" name="localisation" required>
                    <option value="cotonou">Cotonou</option>
                    <option value="porto_novo">Porto-Novo</option>
                    <option value="rural">Zone rurale</option>
                    <option value="autre">Autre</option>
                </select>
            </div>

            <div class="form-group">
                <label for="equipements">Équipements supplémentaires :</label>
                <input type="checkbox" name="equipements[]" value="piscine"> Piscine
                <input type="checkbox" name="equipements[]" value="garage"> Garage
                <input type="checkbox" name="equipements[]" value="terrasse"> Terrasse
                <input type="checkbox" name="equipements[]" value="jardin"> Jardin
            </div>

            <button type="submit">Estimer le bien</button>
        </form>
    </div>
</body>
</html>
