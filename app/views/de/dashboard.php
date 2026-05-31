<?php
// File : app/views/de/dashboard.php
// Dashboard de la Direction des Études
// Affiche les stats globales et les actions rapides

ob_start();
?>

<div class="page-header">
    <h1>Dashboard</h1>
    <p>Direction des Études — Vue d'ensemble</p>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card stat-blue">
        <span class="stat-value"><?= $stats['total_etudiants'] ?></span>
        <span class="stat-label">Étudiants inscrits</span>
    </div>
    <div class="stat-card stat-green">
        <span class="stat-value"><?= $stats['total_diplomes'] ?></span>
        <span class="stat-label">Diplômés</span>
    </div>
    <div class="stat-card stat-navy">
        <span class="stat-value"><?= $stats['total_professeurs'] ?></span>
        <span class="stat-label">Professeurs</span>
    </div>
    <div class="stat-card stat-red">
        <span class="stat-value"><?= $stats['total_memoires'] ?></span>
        <span class="stat-label">Mémoires publiés</span>
    </div>
</div>

<!-- Actions rapides -->
<div class="quick-actions">
    <h2>Actions rapides</h2>
    <div class="quick-actions-grid">

        <a href="<?= BASE_URL ?>/de/etudiants" class="quick-action-card">
            <div class="quick-action-icon icon-blue">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
            <div class="quick-action-text">
                <strong>Gérer les étudiants</strong>
                <span>Créer, inscrire, diplômer</span>
            </div>
            <i class="fa-solid fa-chevron-right quick-action-arrow"></i>
        </a>

        <a href="<?= BASE_URL ?>/de/professeurs" class="quick-action-card">
            <div class="quick-action-icon icon-navy">
                <i class="fa-solid fa-chalkboard-user"></i>
            </div>
            <div class="quick-action-text">
                <strong>Gérer les professeurs</strong>
                <span>Créer et consulter</span>
            </div>
            <i class="fa-solid fa-chevron-right quick-action-arrow"></i>
        </a>

        <a href="<?= BASE_URL ?>/de/memoires/archiver" class="quick-action-card">
            <div class="quick-action-icon icon-red">
                <i class="fa-solid fa-file-arrow-up"></i>
            </div>
            <div class="quick-action-text">
                <strong>Archiver un mémoire</strong>
                <span>Publier un ancien mémoire</span>
            </div>
            <i class="fa-solid fa-chevron-right quick-action-arrow"></i>
        </a>

        <a href="<?= BASE_URL ?>/de/referentiel" class="quick-action-card">
            <div class="quick-action-icon icon-green">
                <i class="fa-solid fa-building-columns"></i>
            </div>
            <div class="quick-action-text">
                <strong>Référentiel</strong>
                <span>Filières, niveaux, centres</span>
            </div>
            <i class="fa-solid fa-chevron-right quick-action-arrow"></i>
        </a>

    </div>
</div>

<!-- Derniers mémoires archivés -->
<div class="card" style="margin-top: 24px">
    <div class="card-header">
        <h3>
            <i class="fa-solid fa-clock-rotate-left"></i>
            Derniers mémoires archivés
        </h3>
        <a href="<?= BASE_URL ?>/de/memoires" class="btn btn-outline btn-sm">
            Voir tous
        </a>
    </div>
    <div class="card-body">
        <?php if (empty($derniersMemoires)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-book fa-2x"></i>
                <p>Aucun mémoire archivé pour l'instant.</p>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Auteur</th>
                            <th>Filière</th>
                            <th>Année</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($derniersMemoires as $m): ?>
                            <tr>
                                <td data-label="Titre">
                                    <a href="<?= BASE_URL ?>/catalogue/memoire/<?= $m['id_memoire'] ?>" class="link-primary">
                                        <?= htmlspecialchars($m['titre']) ?>
                                    </a>
                                </td>
                                <td data-label="Auteur">
                                    <?= htmlspecialchars($m['auteur_prenom'] . ' ' . $m['auteur_nom']) ?>
                                </td>
                                <td data-label="Filière">
                                    <?= htmlspecialchars($m['filiere'] ?? '—') ?>
                                </td>
                                <td data-label="Année">
                                    <?= htmlspecialchars($m['annee'] ?? '—') ?>
                                </td>
                                <td data-label="Date">
                                    <?= date('d/m/Y', strtotime($m['date_soumission'])) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
$title   = 'Dashboard DE';
require_once ROOT_PATH . '/app/views/layouts/main.php';
?>