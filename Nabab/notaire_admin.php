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

// Traiter l'approbation ou le rejet
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = $_GET['id'];
    $statut = ($action == 'approuver') ? 'approuvé' : 'rejeté';

    // Mise à jour du statut de la demande
    $sqlUpdate = "UPDATE notaire SET statut = :statut WHERE id_notaire = :id";
    $stmtUpdate = $pdo->prepare($sqlUpdate);
    $stmtUpdate->execute([':statut' => $statut, ':id' => $id]);

    // Rediriger pour que la page se recharge et que la demande disparaisse de la liste
    header('Location: notaire_admin.php');
    exit;  // Terminer le script ici pour éviter tout autre traitement
}

// Récupérer les demandes en attente
$sql = "SELECT * FROM notaire WHERE statut = 'en attente'";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$demandeurs = $stmt->fetchAll();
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
        a {
            background-color: #4caf50;
            border: none;
            border-radius: 3px;
            color: white;
            padding: 6px;
            text-align: center;
            font-weight: bold;
            margin: 5px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h1>Les demandes en attente</h1>
    <?php if (empty($demandeurs)): ?>
        <p>Aucune demande en attente.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Nom et Prénoms</th>
                <th>Email</th>
                <th>Statut</th>
                <th>Approbation</th>
                <th>Rejet</th>
                <th>Information</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($demandeurs as $demandeur): ?>
            <tr>
                <td><?php echo htmlspecialchars($demandeur['nom_prenom_notaire']); ?></td>
                <td><?php echo htmlspecialchars($demandeur['email_notaire']); ?></td>
                <td><?php echo htmlspecialchars($demandeur['statut']); ?></td>
                <td><a href="?action=approuver&id=<?php echo $demandeur['id_notaire']; ?>">Approuver</a></td>
                <td><a href="?action=rejet&id=<?php echo $demandeur['id_notaire']; ?>">Rejeter</a></td>
                <td><a href="notaire_info.php?id=<?php echo $demandeur['id_notaire']; ?>">Information</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</body>
</html>

