<!-- File : app/views/layouts/pdf.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre) ?> — Lecteur</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/pdf.css">
</head>
<body class="pdf-body">

<!-- Topbar sombre -->
<div class="pdf-topbar">
	<?php 
		$return_map = [
			'professeur' => BASE_URL . '/professeur/memoires',
			'catalogue'  => BASE_URL . '/catalogue/memoire/' . $id_memoire,
			'etudiant'   => BASE_URL . '/etudiant/mon-memoire',
		];
		$return_url = $return_map[$_GET['return'] ?? 'catalogue'] ?? BASE_URL . '/catalogue/memoire/' . $id_memoire;
	?>
	<a href="<?= $return_url ?>" class="pdf-back">
		<i class="fa-solid fa-arrow-left"></i>
		Retour
	</a>
    <div class="pdf-topbar-title">
        <i class="fa-solid fa-lock"></i>
        <?= htmlspecialchars($titre) ?>
    </div>
    <div class="pdf-topbar-badge">
        <i class="fa-solid fa-ban"></i>
        Téléchargement désactivé
    </div>
</div>

<!-- Corps du lecteur -->
<div class="pdf-layout">

    <!-- Zone canvas PDF.js -->
    <div class="pdf-viewer-zone">

        <!-- Barre de navigation PDF -->
        <div class="pdf-controls">
            <button onclick="prevPage()" id="btn-prev" disabled>
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <span class="pdf-page-info">
                Page <span id="page-num">1</span> / <span id="page-count">—</span>
            </span>
            <button onclick="nextPage()" id="btn-next" disabled>
                <i class="fa-solid fa-chevron-right"></i>
            </button>
            <div class="pdf-zoom">
                <button onclick="zoomOut()"><i class="fa-solid fa-minus"></i></button>
                <span id="zoom-level">100%</span>
                <button onclick="zoomIn()"><i class="fa-solid fa-plus"></i></button>
            </div>
        </div>

        <!-- Canvas où PDF.js rend le PDF -->
        <div class="pdf-canvas-wrapper">
            <canvas id="pdf-canvas"></canvas>
            <div class="pdf-loading" id="pdf-loading">
                <i class="fa-solid fa-spinner fa-spin fa-2x"></i>
                <p>Chargement du mémoire...</p>
            </div>
        </div>

    </div>

    <!-- Panel infos droite -->
    <div class="pdf-sidebar">

        <!-- Infos mémoire -->
        <div class="pdf-info-block">
            <h3><i class="fa-solid fa-graduation-cap"></i> Informations</h3>
            <div class="pdf-info-item">
                <span class="pdf-info-label">Auteur</span>
                <span class="pdf-info-value"><?= htmlspecialchars($auteur) ?></span>
            </div>
            <?php if (!empty($memo['filiere'])): ?>
            <div class="pdf-info-item">
                <span class="pdf-info-label">Filière</span>
                <span class="pdf-info-value"><?= htmlspecialchars($memo['filiere']) ?></span>
            </div>
            <?php endif; ?>
            <?php if (!empty($memo['niveau'])): ?>
            <div class="pdf-info-item">
                <span class="pdf-info-label">Niveau</span>
                <span class="pdf-info-value"><?= htmlspecialchars($memo['niveau']) ?></span>
            </div>
            <?php endif; ?>
            <?php if (!empty($memo['centre'])): ?>
            <div class="pdf-info-item">
                <span class="pdf-info-label">Centre</span>
                <span class="pdf-info-value"><?= htmlspecialchars($memo['centre']) ?></span>
            </div>
            <?php endif; ?>
            <?php if (!empty($memo['annee'])): ?>
            <div class="pdf-info-item">
                <span class="pdf-info-label">Année</span>
                <span class="pdf-info-value"><?= htmlspecialchars($memo['annee']) ?></span>
            </div>
            <?php endif; ?>
            <?php if (!empty($memo['professeur'])): ?>
            <div class="pdf-info-item">
                <span class="pdf-info-label">Directeur</span>
                <span class="pdf-info-value"><?= htmlspecialchars($memo['professeur']) ?></span>
            </div>
            <?php endif; ?>
        </div>

        <!-- Sécurité -->
        <div class="pdf-security-block">
            <i class="fa-solid fa-shield-halved"></i>
            <div>
                <p>Document protégé</p>
                <small>Clic droit · Copie · Impression bloqués</small>
            </div>
        </div>

    </div>

</div>

<script>
    const BASE_URL   = '<?= BASE_URL ?>';
    const PDF_URL    = BASE_URL + '/pdf/raw/<?= $id_memoire ?>';
    const ID_MEMOIRE = <?= $id_memoire ?>;
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/pdfviewer.js"></script>

</body>
</html>