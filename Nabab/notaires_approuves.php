<?php
// Connexion à la base de données
$host = 'localhost';
$dbname = 'admin';
$username = 'root';
$password = '';
$dsn = "mysql:host=$host;dbname=$dbname";
$options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Gérer la suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id_notaire = $_POST['id'];

    // Requête de suppression
    $sql = "DELETE FROM notaire WHERE id_notaire = :id_notaire";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id_notaire', $id_notaire, PDO::PARAM_INT);

    if ($stmt->execute()) {
        // Rediriger pour éviter la soumission multiple du formulaire
        header("Location: notaire_liste.php");
        exit;
    } else {
        echo "Erreur lors de la suppression.";
    }
}

// Récupérer les notaires approuvés
$sql = "SELECT * FROM notaire WHERE statut = 'approuvé'";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$notaires = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nabab</title>
    <style>
        body {
            width: 50%;
            margin: auto;
        }
        table {
            border-collapse: collapse;
            margin: 25px 0;
            padding: 5px;
            font-size: 0.9em;
            font-family: sans-serif;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
        }
        td, th {
            padding: 10px;
            text-align: center;
        }
        thead {
            padding: 30px;
        }
        tbody tr {
            border-bottom: 1px solid #dddddd;
        }
        thead tr, tfoot tr {
            background-color: #009879;
            color: #ffffff;
            text-align: center;
        }
        tbody tr.active-row {
            font-weight: bold;
            color: #009879;
        }
        tbody tr:nth-of-type(even) {
            background-color: #f3f3f3;
        }
        input[type="submit"] {
            background-color: #4caf50;
            border: none;
            border-radius: 3px;
            color: white;
            padding: 6px;
            text-align: center;
            font-weight: bold;
            margin: 5px;
        }
    </style>
    <script>
        // Fonction de confirmation de suppression
        function confirmDeletion() {
            return confirm("Êtes-vous sûr de vouloir supprimer ce notaire ?");
        }
    </script>
</head>
<body>
    <h1>Liste des Notaires</h1>
    <table>
        <thead>
        <tr>
            <th>Nom et Prénoms</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Suppression</th>
        </tr>
        </thead>
        <tbody>
            <?php foreach ($notaires as $notaire): ?>
                <tr>
                    <td><?php echo htmlspecialchars($notaire['nom_prenom_notaire']); ?></td>
                    <td><?php echo htmlspecialchars($notaire['email_notaire']); ?></td>
                    <td><?php echo htmlspecialchars($notaire['telephone_notaire']); ?></td>
                    <td>
                        <form action="notaire_suppression.php" method="POST" onsubmit="return confirmDeletion();">
                            <input type="hidden" name="id" value="<?php echo $notaire['id_notaire']; ?>">
                            <input type="submit" value="Supprimer">
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4">Messages non lus</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
