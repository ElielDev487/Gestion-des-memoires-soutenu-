<?php
// File : app/views/referentiel/index.php
// Vue du référentiel pour la Direction des Études
// Gestion des filières, niveaux, centres et années académiques

ob_start();
?>

<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1>Référentiel</h1>
            <p>Gérez les filières, niveaux, centres et années académiques</p>
        </div>
    </div>
</div>

<div class="referentiel-grid">

    <!-- ── FILIÈRES ──────────────────────────────────── -->
    <div class="card">
        <div class="card-header" style="border-left: 4px solid var(--blue);">
            <h3>
                <i class="fa-solid fa-sitemap"></i>
                Filières
                <span class="count-badge"><?= count($filieres) ?></span>
            </h3>
        </div>
        <div class="card-body">

            <!-- Formulaire ajout -->
            <form action="<?= BASE_URL ?>/de/filieres/creer" method="POST" class="ref-add-form">
                <input
                    type="text"
                    name="nom_filiere"
                    placeholder="Nom de la filière..."
                    required
                >
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-plus"></i>
                    Ajouter
                </button>
            </form>

            <!-- Liste -->
            <?php if (empty($filieres)): ?>
                <div class="ref-empty">
                    <i class="fa-solid fa-folder-open"></i>
                    <p>Aucune filière ajoutée</p>
                </div>
            <?php else: ?>
                <ul class="ref-list">
                    <?php foreach ($filieres as $f): ?>
                        <li class="ref-list-item">
                            <span><?= htmlspecialchars($f['nom_filiere']) ?></span>
                            <form
                                action="<?= BASE_URL ?>/de/filieres/supprimer/<?= $f['id_filiere'] ?>"
                                method="POST"
                                onsubmit="return confirm('Supprimer cette filière ?')"
                            >
                                <button type="submit" class="btn-icon btn-icon-danger">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

        </div>
    </div>

    <!-- ── NIVEAUX ───────────────────────────────────── -->
    <div class="card">
        <div class="card-header" style="border-left: 4px solid var(--navy);">
            <h3>
                <i class="fa-solid fa-layer-group"></i>
                Niveaux
                <span class="count-badge"><?= count($niveaux) ?></span>
            </h3>
        </div>
        <div class="card-body">

            <form action="<?= BASE_URL ?>/de/niveaux/creer" method="POST" class="ref-add-form">
                <input
                    type="text"
                    name="libelle"
                    placeholder="Ex : Licence, Master..."
                    required
                >
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-plus"></i>
                    Ajouter
                </button>
            </form>

            <?php if (empty($niveaux)): ?>
                <div class="ref-empty">
                    <i class="fa-solid fa-folder-open"></i>
                    <p>Aucun niveau ajouté</p>
                </div>
            <?php else: ?>
                <ul class="ref-list">
                    <?php foreach ($niveaux as $n): ?>
                        <li class="ref-list-item">
                            <span><?= htmlspecialchars($n['libelle']) ?></span>
                            <form
                                action="<?= BASE_URL ?>/de/niveaux/supprimer/<?= $n['id_niveau'] ?>"
                                method="POST"
                                onsubmit="return confirm('Supprimer ce niveau ?')"
                            >
                                <button type="submit" class="btn-icon btn-icon-danger">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

        </div>
    </div>

    <!-- ── CENTRES ───────────────────────────────────── -->
    <div class="card">
        <div class="card-header" style="border-left: 4px solid var(--red);">
            <h3>
                <i class="fa-solid fa-building-columns"></i>
                Centres
                <span class="count-badge"><?= count($centres) ?></span>
            </h3>
        </div>
        <div class="card-body">

            <form action="<?= BASE_URL ?>/de/centres/creer" method="POST" class="ref-add-form">
                <input
                    type="text"
                    name="nom_centre"
                    placeholder="Nom du centre..."
                    required
                >
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-plus"></i>
                    Ajouter
                </button>
            </form>

            <?php if (empty($centres)): ?>
                <div class="ref-empty">
                    <i class="fa-solid fa-folder-open"></i>
                    <p>Aucun centre ajouté</p>
                </div>
            <?php else: ?>
                <ul class="ref-list">
                    <?php foreach ($centres as $c): ?>
                        <li class="ref-list-item">
                            <span><?= htmlspecialchars($c['nom_centre']) ?></span>
                            <form
                                action="<?= BASE_URL ?>/de/centres/supprimer/<?= $c['id_centre'] ?>"
                                method="POST"
                                onsubmit="return confirm('Supprimer ce centre ?')"
                            >
                                <button type="submit" class="btn-icon btn-icon-danger">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

        </div>
    </div>

    <!-- ── ANNÉES ACADÉMIQUES ─────────────────────────── -->
    <div class="card">
        <div class="card-header" style="border-left: 4px solid var(--green);">
            <h3>
                <i class="fa-solid fa-calendar-alt"></i>
                Années académiques
                <span class="count-badge"><?= count($annees) ?></span>
            </h3>
        </div>
        <div class="card-body">

            <form action="<?= BASE_URL ?>/de/annees/creer" method="POST" class="ref-add-form">
                <input
                    type="text"
                    name="libelle"
                    placeholder="Ex : 2024-2025..."
                    required
                >
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-plus"></i>
                    Ajouter
                </button>
            </form>

            <?php if (empty($annees)): ?>
                <div class="ref-empty">
                    <i class="fa-solid fa-folder-open"></i>
                    <p>Aucune année ajoutée</p>
                </div>
            <?php else: ?>
                <ul class="ref-list">
                    <?php foreach ($annees as $a): ?>
                        <li class="ref-list-item">
                            <span><?= htmlspecialchars($a['libelle']) ?></span>
                            <form
                                action="<?= BASE_URL ?>/de/annees/supprimer/<?= $a['id_annee_academique'] ?>"
                                method="POST"
                                onsubmit="return confirm('Supprimer cette année académique ?')"
                            >
                                <button type="submit" class="btn-icon btn-icon-danger">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

        </div>
    </div>

</div>

<?php
$content = ob_get_clean();
$title   = 'Référentiel';
require_once ROOT_PATH . '/app/views/layouts/main.php';
?>