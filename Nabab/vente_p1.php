<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendre votre bien</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
            width: 400px;
            text-align: left;
            box-sizing: border-box;
            margin-left: 33%;
            margin-top: 100px;
        }
        h1 {
            font-size: 24px;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .emoji {
            font-size: 1.5em;
            vertical-align: middle;
        }
        p {
            font-size: 16px;
            color: #666;
            margin-top: 10px;
            line-height: 1.5;
        }
        .address-label {
            font-size: 14px;
            margin-top: 20px;
            color: #333;
            display: block;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            margin-top: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        .button {
            padding: 10px 20px;
            background-color: #00B98E;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            text-align: center;
            flex: 1;
            margin: 0 5px;
            display: inline-block;
            transition: background-color 0.3s;
        }
        .button:hover {
            background-color: #555;
        }
        .containere{
            width: 100%;
            height: 100vh;
            background-image: linear-gradient(rgba(0,0,50,0.8),rgba(0,0,50,0.8)),url(img/istockphoto-506903162-612x612.jpg);
            background-position: center;
            background-size: cover;
            position: relative;
        }
        
    </style>
</head>
<body>
    <div class="containere">
    <div class="container">
        <h1>Vendez en toute simplicité votre bien. <span class="emoji">🏡</span></h1>
        <p>Profitez de l'attractivité de notre communauté d'acquéreurs pour vendre votre bien en ligne au plus vite et au meilleur prix.</p>
        <p>Dites-nous où se trouve votre bien ?</p>
        <label for="address" class="address-label">Adresse du bien</label>
        <input type="text" id="address" name="address" placeholder="13 rue Louis Néel, 59260 Lezennes">
        <div class="buttons">
            <a href="vente.php" class="button">Retour</a>
            <a href="vente_p2.php?address=" class="button" id="nextButton">Suivant</a>
        </div>
    </div>
    </div>

    <script>
        // Ajouter l'adresse à l'URL du lien "Suivant"
        document.getElementById('nextButton').addEventListener('click', function(e) {
            var address = document.getElementById('address').value;
            if (address) {
                this.href = 'vente_p2.php?address=' + encodeURIComponent(address);
            } else {
                e.preventDefault(); // Empêcher la soumission si l'adresse est vide
                alert("Veuillez entrer l'adresse du bien.");
            }
        });
    </script>
</body>
</html>