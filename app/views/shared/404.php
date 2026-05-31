<?php
// File : app/views/shared/404.php
// Page simple pour les pages non trouvées
if (!defined('ROOT_PATH')) {
	http_response_code(404);
}
?>
<!doctype html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<title>404 - Page non trouvée</title>
	<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/main.css">
</head>
<body>
	<div class="page-content" style="display:flex;align-items:center;justify-content:center;min-height:60vh;">
		<div style="text-align:center;max-width:640px;">
			<h1 style="font-size:48px;margin-bottom:8px;">404</h1>
			<h2>Page non trouvée</h2>
			<p>La ressource demandée est introuvable ou n'existe pas.</p>
			<p>
				<a href="<?= BASE_URL ?>" class="btn btn-primary">Retour à l'accueil</a>
			</p>
		</div>
	</div>
</body>
</html>
