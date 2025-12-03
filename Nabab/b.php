<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flatpickr Exemple</title>
    <!-- CSS de Flatpickr -->
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
</head>
<body>
    <h1>Calendrier interactif avec Flatpickr</h1>
    <input type="text" id="calendar" placeholder="Sélectionnez une date">

    <!-- JavaScript de Flatpickr -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        // Initialisation de Flatpickr
        flatpickr("#calendar", {
            enableTime: true,  // Permet de sélectionner l'heure
            dateFormat: "Y-m-d H:i", // Format de la date
            minDate: "today", // Désactive les dates antérieures à aujourd'hui
            locale: "fr",     // Définit la langue en français
            onChange: function(selectedDates, dateStr, instance) {
                console.log("Date sélectionnée : ", dateStr);
            }
        });
    </script>
</body>
</html>