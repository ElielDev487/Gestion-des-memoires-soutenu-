<?php
// File : app/views/shared/403.php
// Page simple pour les accès refusés
if (!defined('ROOT_PATH')) {
	http_response_code(403);
}
?>
<!doctype html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<title>403 - Accès refusé</title>
	<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/main.css">
</head>
<body>
	<div class="page-content" style="display:flex;align-items:center;justify-content:center;min-height:60vh;">
		<div style="text-align:center;max-width:640px;">
			<h1 style="font-size:48px;margin-bottom:8px;">403</h1>
			<h2>Accès refusé</h2>
			<p>Vous n'avez pas les autorisations nécessaires pour consulter cette page.</p>
			<p>
				<a href="<?= BASE_URL ?>" class="btn btn-primary">Retour à l'accueil</a>
			</p>
		</div>
	</div>
</body>
</html>
