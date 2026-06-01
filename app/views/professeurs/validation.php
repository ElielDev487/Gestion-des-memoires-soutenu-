<?php
// File : app/views/professeurs/validation.php
// Page de validation d'un mémoire — le professeur peut lire et décider

ob_start();
?>

<div class="page-header">
    <h1>Validation du mémoire</h1>
    <p>Examinez et validez ou refusez ce mémoire</p>
</div>

<!-- Conteneur principal -->
<div class="validation-container">

    <!-- Colonne gauche : Infos du mémoire -->
    <div class="validation-infos">
        <div class="card">
            <div class="card-header">
                <h2>Informations du mémoire</h2>
            </div>
            <div class="card-body">

                <!-- Titre -->
                <div class="validation-info-block">
                    <label>Titre</label>
                    <p><?= htmlspecialchars($memo['titre']) ?></p>
                </div>

                <!-- Thème -->
                <div class="validation-info-block">
                    <label>Thème</label>
                    <p><?= htmlspecialchars($memo['theme']) ?></p>
                </div>

                <!-- Résumé -->
                <div class="validation-info-block">
                    <label>Résumé</label>
                    <p><?= htmlspecialchars($memo['resume'] ?? '—') ?></p>
                </div>

                <!-- Auteur -->
                <div class="validation-info-row">
                    <div class="validation-info-col">
                        <label>Auteur</label>
                        <p><?= htmlspecialchars($memo['auteur_prenom'] . ' ' . $memo['auteur_nom']) ?></p>
                    </div>
                </div>

                <!-- Infos académiques -->
                <div class="validation-info-row">
                    <div class="validation-info-col">
                        <label>Filière</label>
                        <p><?= htmlspecialchars($memo['filiere'] ?? '—') ?></p>
                    </div>
                    <div class="validation-info-col">
                        <label>Niveau</label>
                        <p><?= htmlspecialchars($memo['niveau'] ?? '—') ?></p>
                    </div>
                </div>

                <div class="validation-info-row">
                    <div class="validation-info-col">
                        <label>Centre</label>
                        <p><?= htmlspecialchars($memo['centre'] ?? '—') ?></p>
                    </div>
                    <div class="validation-info-col">
                        <label>Année académique</label>
                        <p><?= htmlspecialchars($memo['annee'] ?? '—') ?></p>
                    </div>
                </div>

                <!-- Dates -->
                <div class="validation-info-row">
                    <div class="validation-info-col">
                        <label>Soumis le</label>
                        <p><?= date('d/m/Y à H:i', strtotime($memo['date_soumission'])) ?></p>
                    </div>
                </div>

                <!-- Statut actuel -->
                <div class="validation-info-block">
                    <label>Statut actuel</label>
                    <?php
                    $statuts = [
                        'en_attente' => ['label' => 'En attente', 'class' => 'badge-orange'],
                        'publie'     => ['label' => 'Publié',     'class' => 'badge-green'],
                        'refuse'     => ['label' => 'Refusé',     'class' => 'badge-red'],
                    ];
                    $st = $statuts[$memo['statut']] ?? ['label' => $memo['statut'], 'class' => 'badge-gray'];
                    ?>
                    <span class="badge <?= $st['class'] ?>">
                        <?= $st['label'] ?>
                    </span>
                </div>

            </div>
        </div>

        <!-- Actions de validation (seulement si en attente) -->
        <?php if ($memo['statut'] === 'en_attente'): ?>
        <div class="card" style="margin-top: 20px;">
            <div class="card-header">
                <h3>Actions</h3>
            </div>
            <div class="card-body">
                <div class="validation-actions">
                    <a href="<?= BASE_URL ?>/professeur/valider/<?= $memo['id_memoire'] ?>"
                       class="btn btn-success btn-full"
                       onclick="return confirm('Êtes-vous sûr de vouloir valider et publier ce mémoire ?')">
                        <i class="fa-solid fa-check-circle"></i>
                        Valider et publier
                    </a>
                    <a href="<?= BASE_URL ?>/professeur/refuser/<?= $memo['id_memoire'] ?>"
                       class="btn btn-danger btn-full"
                       onclick="return confirm('Êtes-vous sûr de vouloir refuser ce mémoire ?')">
                        <i class="fa-solid fa-times-circle"></i>
                        Refuser
                    </a>
                    <a href="<?= BASE_URL ?>/professeur/memoires"
                       class="btn btn-outline btn-full">
                        <i class="fa-solid fa-arrow-left"></i>
                        Retour à la liste
                    </a>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="card" style="margin-top: 20px;">
            <div class="card-body">
                <div class="empty-state">
                    <i class="fa-solid fa-info-circle fa-2x" style="color: var(--navy);"></i>
                    <p>Ce mémoire a déjà été traité et ne peut plus être modifié.</p>
                </div>
                <a href="<?= BASE_URL ?>/professeur/memoires" class="btn btn-outline" style="margin-top: 16px;">
                    <i class="fa-solid fa-arrow-left"></i>
                    Retour à la liste
                </a>
            </div>
        </div>
        <?php endif; ?>

    </div>

    <!-- Colonne droite : Lecteur PDF -->
    <div class="validation-pdf">
        <div class="card">
            <div class="card-header">
                <h2>Document</h2>
            </div>
            <div class="card-body" style="padding: 0;">
                <div class="validation-pdf-container">
                    <iframe src="<?= BASE_URL ?>/pdf/<?= $memo['id_memoire'] ?>?return=professeur"
                            class="validation-pdf-iframe"
                            frameborder="0"></iframe>
                </div>
                <a href="<?= BASE_URL ?>/pdf/<?= $memo['id_memoire'] ?>?return=professeur"
                   class="btn btn-outline btn-full"
                   target="_blank"
                   style="margin: 12px;">
                    <i class="fa-solid fa-external-link"></i>
                    Ouvrir en plein écran
                </a>
            </div>
        </div>
    </div>

</div>

<?php
$content = ob_get_clean();
$title   = 'Validation — ' . htmlspecialchars($memo['titre']);
require_once ROOT_PATH . '/app/views/layouts/main.php';
?>
