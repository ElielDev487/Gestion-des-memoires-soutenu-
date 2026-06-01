<?php
// File : app/views/etudiant/mon_memoire.php
// Page de suivi du mémoire soumis par l'étudiant

ob_start();
?>

<div class="page-header">
    <h1>Mon mémoire</h1>
    <p>Suivi de votre mémoire soumis</p>
</div>

<?php if (!$memo): ?>

    <!-- Pas encore soumis -->
    <div class="card">
        <div class="card-body">
            <div class="etudiant-status-block">
                <div class="etudiant-status-icon">
                    <i class="fa-solid fa-file-circle-question"></i>
                </div>
                <p>Vous n'avez pas encore soumis de mémoire.</p>

                <?php if (($etudiantData['type_etudiant'] ?? '') === 'diplome' && ($etudiantData['peut_soumettre'] ?? false)): ?>
                    <a href="<?= BASE_URL ?>/etudiant/soumettre" class="btn btn-primary" style="margin-top: 16px;">
                        <i class="fa-solid fa-upload"></i>
                        Soumettre mon mémoire
                    </a>
                <?php elseif (($etudiantData['type_etudiant'] ?? '') !== 'diplome'): ?>
                    <small>Vous devez être diplômé pour soumettre un mémoire.</small>
                <?php endif; ?>

            </div>
        </div>
    </div>

<?php else: ?>

    <!-- Statut du mémoire -->
    <div class="card memoire-statut-card">
        <div class="card-body">
            <div class="memoire-statut-header">
                <div class="memoire-statut-icon
                    <?= $memo['statut'] === 'publie' ? 'statut-publie' : ($memo['statut'] === 'refuse' ? 'statut-refuse' : 'statut-attente') ?>
                ">
                    <?php if ($memo['statut'] === 'publie'): ?>
                        <i class="fa-solid fa-circle-check"></i>
                    <?php elseif ($memo['statut'] === 'refuse'): ?>
                        <i class="fa-solid fa-circle-xmark"></i>
                    <?php else: ?>
                        <i class="fa-solid fa-clock"></i>
                    <?php endif; ?>
                </div>
                <div>
                    <h2><?= htmlspecialchars($memo['titre']) ?></h2>
                    <?php
                    $statuts = [
                        'en_attente' => ['label' => 'En attente de validation', 'class' => 'badge-orange'],
                        'publie'     => ['label' => 'Publié dans le catalogue', 'class' => 'badge-green'],
                        'refuse'     => ['label' => 'Refusé',                   'class' => 'badge-red'],
                    ];
                    $st = $statuts[$memo['statut']] ?? ['label' => $memo['statut'], 'class' => 'badge-gray'];
                    ?>
                    <span class="badge <?= $st['class'] ?>"><?= $st['label'] ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Infos du mémoire -->
    <div class="detail-layout" style="margin-top: 20px;">

        <div class="detail-main">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fa-solid fa-circle-info"></i> Détails</h3>
                </div>
                <div class="card-body info-list">
                    <div class="info-item">
                        <span class="info-label"><i class="fa-solid fa-tag"></i> Thème</span>
                        <span class="info-value"><?= htmlspecialchars($memo['theme']) ?></span>
                    </div>
                    <?php if (!empty($memo['professeur'])): ?>
                    <div class="info-item">
                        <span class="info-label"><i class="fa-solid fa-chalkboard-user"></i> Directeur</span>
                        <span class="info-value"><?= htmlspecialchars($memo['professeur']) ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="info-item">
                        <span class="info-label"><i class="fa-solid fa-calendar"></i> Soumis le</span>
                        <span class="info-value"><?= date('d/m/Y à H:i', strtotime($memo['date_soumission'])) ?></span>
                    </div>
                    <?php if (!empty($memo['date_publication'])): ?>
                    <div class="info-item">
                        <span class="info-label"><i class="fa-solid fa-calendar-check"></i> Publié le</span>
                        <span class="info-value"><?= date('d/m/Y', strtotime($memo['date_publication'])) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (!empty($memo['resume'])): ?>
            <div class="card" style="margin-top: 16px;">
                <div class="card-header">
                    <h3><i class="fa-solid fa-align-left"></i> Résumé</h3>
                </div>
                <div class="card-body">
                    <p style="font-size: 13px; line-height: 1.7; color: var(--dark);">
                        <?= nl2br(htmlspecialchars($memo['resume'])) ?>
                    </p>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar actions -->
        <div class="detail-sidebar">
            <?php if ($memo['statut'] === 'publie'): ?>
                <div class="card">
                    <div class="card-body" style="text-align: center; padding: 20px;">
                        <i class="fa-solid fa-circle-check fa-2x" style="color: var(--green); margin-bottom: 12px;"></i>
                        <p style="font-size: 13px; color: var(--dark); font-weight: 600; margin-bottom: 16px;">
                            Votre mémoire est publié !
                        </p>
                        <a href="<?= BASE_URL ?>/catalogue/memoire/<?= $memo['id_memoire'] ?>" class="btn btn-primary btn-full">
                            <i class="fa-solid fa-eye"></i>
                            Voir dans le catalogue
                        </a>
                        <a href="<?= BASE_URL ?>/pdf/<?= $memo['id_memoire'] ?>?return=etudiant" class="btn btn-outline btn-full" style="margin-top: 8px;" target="_blank">
                            <i class="fa-solid fa-book-open-reader"></i>
                            Lire le mémoire
                        </a>
                    </div>
                </div>
            <?php elseif ($memo['statut'] === 'refuse'): ?>
                <div class="card">
                    <div class="card-body" style="text-align: center; padding: 20px;">
                        <i class="fa-solid fa-circle-xmark fa-2x" style="color: var(--red); margin-bottom: 12px;"></i>
                        <p style="font-size: 13px; color: var(--dark); font-weight: 600; margin-bottom: 8px;">
                            Mémoire refusé
                        </p>
                        <p style="font-size: 12px; color: var(--gray);">
                            Contactez votre professeur directeur pour plus d'informations.
                        </p>
                    </div>
                </div>
            <?php else: ?>
                <div class="card">
                    <div class="card-body" style="text-align: center; padding: 20px;">
                        <i class="fa-solid fa-clock fa-2x" style="color: var(--orange); margin-bottom: 12px;"></i>
                        <p style="font-size: 13px; color: var(--dark); font-weight: 600; margin-bottom: 8px;">
                            En attente de validation
                        </p>
                        <p style="font-size: 12px; color: var(--gray);">
                            Votre professeur directeur va examiner votre mémoire.
                        </p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Stats -->
            <div class="card" style="margin-top: 16px;">
                <div class="card-body">
                    <div class="info-list">
                        <div class="info-item">
                            <span class="info-label"><i class="fa-solid fa-heart"></i> Likes</span>
                            <span class="info-value"><?= $memo['nb_likes'] ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label"><i class="fa-solid fa-comments"></i> Commentaires</span>
                            <span class="info-value"><?= $memo['nb_commentaires'] ?></span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

<?php endif; ?>

<?php
$content = ob_get_clean();
$title   = 'Mon mémoire';
require_once ROOT_PATH . '/app/views/layouts/main.php';
?>