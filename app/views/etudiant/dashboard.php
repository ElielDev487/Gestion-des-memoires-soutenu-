<?php
// File : app/views/etudiant/dashboard.php
// Dashboard de l'étudiant connecté

ob_start();
?>

<div class="page-header">
    <h1>Bonjour, <?= htmlspecialchars($etudiantData['prenom'] ?? 'Étudiant') ?> 👋</h1>
    <p>
        <?= htmlspecialchars($etudiantData['nom_filiere'] ?? '') ?>
        <?php if (!empty($etudiantData['niveau'])): ?>
            · <?= htmlspecialchars($etudiantData['niveau']) ?>
        <?php endif; ?>
        <?php if (!empty($etudiantData['nom_centre'])): ?>
            · <?= htmlspecialchars($etudiantData['nom_centre']) ?>
        <?php endif; ?>
        <?php if (!empty($etudiantData['annee_academique'])): ?>
            · <?= htmlspecialchars($etudiantData['annee_academique']) ?>
        <?php endif; ?>
    </p>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card stat-blue">
        <span class="stat-value"><?= $totalMemoires ?></span>
        <span class="stat-label">Mémoires disponibles</span>
    </div>
    <div class="stat-card stat-red">
        <span class="stat-value"><?= $nbLikes ?></span>
        <span class="stat-label">Mes likes</span>
    </div>
    <div class="stat-card stat-navy">
        <span class="stat-value"><?= $nbComments ?></span>
        <span class="stat-label">Mes commentaires</span>
    </div>
    <div class="stat-card <?= ($etudiantData['type_etudiant'] ?? '') === 'diplome' ? 'stat-green' : 'stat-orange' ?>">
        <span class="stat-value">
            <?= ($etudiantData['type_etudiant'] ?? '') === 'diplome' ? '✓' : '—' ?>
        </span>
        <span class="stat-label">Statut diplômé</span>
    </div>
</div>

<div class="dashboard-etudiant-grid">

    <!-- Statut mémoire -->
    <div class="card">
        <div class="card-header">
            <h3>
                <i class="fa-solid fa-file-lines"></i>
                Mon mémoire
            </h3>
        </div>
        <div class="card-body">
            <?php if (($etudiantData['type_etudiant'] ?? '') === 'diplome'): ?>
                <?php if ($memoireEtudiant === null): ?>
                    <!-- Diplômé, pas de mémoire -->
                    <div class="alert alert-info">
                        <p>
                            <i class="fa-solid fa-circle-info"></i>
                            Vous êtes autorisé à soumettre votre mémoire.
                        </p>
                    </div>
                    <a href="<?= BASE_URL ?>/etudiant/soumettre" class="btn btn-primary btn-full">
                        <i class="fa-solid fa-upload"></i>
                        Soumettre mon mémoire
                    </a>
                <?php elseif ($memoireEtudiant['statut'] === 'refuse'): ?>
                    <!-- Mémoire refusé → peut resoumettre -->
                    <div class="alert alert-error">
                        <p>
                            <i class="fa-solid fa-circle-xmark"></i>
                            Votre mémoire a été refusé par le professeur.
                        </p>
                    </div>
                    <a href="<?= BASE_URL ?>/etudiant/soumettre" class="btn btn-primary btn-full">
                        <i class="fa-solid fa-redo"></i>
                        Resoumettre mon mémoire
                    </a>
                <?php elseif ($memoireEtudiant['statut'] === 'en_attente'): ?>
                    <!-- Mémoire en attente de validation -->
                    <div class="alert alert-warning">
                        <p>
                            <i class="fa-solid fa-hourglass-end"></i>
                            Votre mémoire est en attente de validation.
                        </p>
                    </div>
                    <a href="<?= BASE_URL ?>/etudiant/mon-memoire" class="btn btn-outline btn-full">
                        <i class="fa-solid fa-eye"></i>
                        Voir mon mémoire
                    </a>
                <?php elseif ($memoireEtudiant['statut'] === 'publie'): ?>
                    <!-- Mémoire publié -->
                    <div class="alert alert-success">
                        <p>
                            <i class="fa-solid fa-circle-check"></i>
                            Votre mémoire a été publié avec succès !
                        </p>
                    </div>
                    <a href="<?= BASE_URL ?>/etudiant/mon-memoire" class="btn btn-outline btn-full">
                        <i class="fa-solid fa-eye"></i>
                        Voir mon mémoire
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <!-- Pas encore diplômé -->
                <div class="etudiant-status-block">
                    <div class="etudiant-status-icon">
                        <i class="fa-solid fa-user-clock"></i>
                    </div>
                    <p>Vous n'êtes pas encore diplômé.</p>
                    <small>La Direction des Études activera votre droit de soumission après l'obtention de votre diplôme.</small>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Accès rapide catalogue -->
    <div class="card">
        <div class="card-header">
            <h3>
                <i class="fa-solid fa-book-open"></i>
                Catalogue
            </h3>
            <a href="<?= BASE_URL ?>/catalogue" class="btn btn-outline btn-sm">
                Voir tout
            </a>
        </div>
        <div class="card-body">
            <?php if (empty($derniersMemoires)): ?>
                <div class="empty-state">
                    <i class="fa-solid fa-book fa-2x"></i>
                    <p>Aucun mémoire publié pour l'instant.</p>
                </div>
            <?php else: ?>
                <div class="memoires-list-simple">
                    <?php foreach ($derniersMemoires as $m): ?>
                        <a href="<?= BASE_URL ?>/catalogue/memoire/<?= $m['id_memoire'] ?>" class="memoire-list-item">
                            <div class="memoire-list-info">
                                <strong><?= htmlspecialchars($m['titre']) ?></strong>
                                <span>
                                    <?= htmlspecialchars($m['auteur_prenom'] . ' ' . $m['auteur_nom']) ?>
                                    <?php if (!empty($m['annee'])): ?>
                                        · <?= htmlspecialchars($m['annee']) ?>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <div class="memoire-list-stats">
                                <span>
                                    <i class="fa-solid fa-heart"></i>
                                    <?= $m['nb_likes'] ?>
                                </span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php
$content = ob_get_clean();
$title   = 'Mon espace';
require_once ROOT_PATH . '/app/views/layouts/main.php';
?>