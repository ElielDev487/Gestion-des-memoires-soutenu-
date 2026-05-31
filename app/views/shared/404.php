<?php
// File : app/views/shared/404.php
// Page d'erreur 404 — Page non trouvée
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Page non trouvée</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/main.css">
</head>
<body class="error-body">

    <div class="error-container">
        <div class="error-icon error-icon-blue">
            <i class="fa-solid fa-map-location-dot"></i>
        </div>
        <h1 class="error-code">404</h1>
        <h2 class="error-title">Page introuvable</h2>
        <p class="error-message">
            La page que vous cherchez n'existe pas ou a été déplacée.
        </p>
        <div class="error-actions">
            <a href="<?= BASE_URL ?>/catalogue" class="btn btn-primary">
                <i class="fa-solid fa-book-open"></i>
                Voir le catalogue
            </a>
            <a href="javascript:history.back()" class="btn btn-outline">
                <i class="fa-solid fa-arrow-left"></i>
                Retour
            </a>
        </div>
    </div>

</body>
</html>