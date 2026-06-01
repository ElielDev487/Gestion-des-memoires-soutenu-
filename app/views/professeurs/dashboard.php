<?php
// File : app/views/professeurs/dashboard.php
// Dashboard du professeur connecté

ob_start();
?>

<div class="page-header">
    <h1>Dashboard</h1>
    <p>Mes mémoires à valider</p>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card stat-orange">
        <span class="stat-value"><?= $stats['en_attente'] ?></span>
        <span class="stat-label">En attente</span>
    </div>
    <div class="stat-card stat-green">
        <span class="stat-value"><?= $stats['publie'] ?></span>
        <span class="stat-label">Validés</span>
    </div>
    <div class="stat-card stat-red">
        <span class="stat-value"><?= $stats['refuse'] ?></span>
        <span class="stat-label">Refusés</span>
    </div>
    <div class="stat-card stat-navy">
        <span class="stat-value"><?= $stats['total'] ?></span>
        <span class="stat-label">Total</span>
    </div>
</div>

<!-- Mémoires en attente -->
<div class="card" style="margin-top: 24px;">
    <div class="card-header">
        <h3>
            <i class="fa-solid fa-clock"></i>
            En attente de validation
            <?php if ($stats['en_attente'] > 0): ?>
                <span class="count-badge" style="background: var(--orange-bg); color: var(--orange);">
                    <?= $stats['en_attente'] ?>
                </span>
            <?php endif; ?>
        </h3>
        <a href="<?= BASE_URL ?>/professeur/memoires" class="btn btn-outline btn-sm">
            Voir tous
        </a>
    </div>
    <div class="card-body">
        <?php if (empty($enAttente)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-circle-check fa-2x" style="color: var(--green);"></i>
                <p>Aucun mémoire en attente. Tout est à jour !</p>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Étudiant</th>
                            <th>Filière</th>
                            <th>Soumis le</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($enAttente as $m): ?>
                            <tr>
                                <td data-label="Titre">
                                    <?= htmlspecialchars($m['titre']) ?>
                                </td>
                                <td data-label="Étudiant">
                                    <?= htmlspecialchars($m['auteur_prenom'] . ' ' . $m['auteur_nom']) ?>
                                </td>
                                <td data-label="Filière">
                                    <?= htmlspecialchars($m['filiere'] ?? '—') ?>
                                </td>
                                <td data-label="Soumis le">
                                    <?= date('d/m/Y', strtotime($m['date_soumission'])) ?>
                                </td>
                                <td data-label="Actions">
                                    <a href="<?= BASE_URL ?>/professeur/validation/<?= $m['id_memoire'] ?>" class="btn btn-sm btn-outline">
                                        <i class="fa-solid fa-info-circle"></i>
                                        Voir plus
                                    </a>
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
$title   = 'Dashboard Professeur';
require_once ROOT_PATH . '/app/views/layouts/main.php';
?>