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
        function confirmDeletion() {
            return confirm("Êtes-vous sûr de vouloir supprimer cette personne ?");
        }
    </script>
</head>
<body>
    <h1>Portail des Agents</h1>
    <table>
        <thead>
        <tr>
            <th>Identifiant</th>
            <th>Nom et prenoms</th>
            <th>Email</th>
            <th>Sujet</th>
            <th>Message</th>
            <th>Suppression</th>
        </tr>
        </thead>
        <?php
        include "connexion.php";
        $req = mysqli_query($link, "SELECT * FROM message");
        while ($res = mysqli_fetch_array($req)) {
        ?>
        <tbody>
        <tr>
            <td><?php echo $res["idmessage"]; ?></td>
            <td><?php echo $res["nom_prenom"]; ?></td>
            <td><?php echo $res["mail"]; ?></td>
            <td><?php echo $res["sujet"]; ?></td>
            <td><?php echo $res["messag"]; ?></td>
            <td>
                <form action="supprimer_message.php" method="POST" onsubmit="return confirmDeletion();">
                    <input type="hidden" name="id" value="<?php echo $res['idmessage']; ?>">
                    <input type="submit" value="Supprimer">
                </form>
            </td>
        </tr>
        </tbody>
        <?php
        }
        ?>
        <tfoot>
            <tr>
                <td colspan="6">Messages non lus</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
