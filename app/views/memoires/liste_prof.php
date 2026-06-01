<?php
// File : app/views/memoires/liste_prof.php
// Liste des mémoires du professeur avec onglets par statut

ob_start();
?>

<div class="page-header">
    <h1>Mes mémoires</h1>
    <p>Gérez les mémoires qui vous sont assignés</p>
</div>

<!-- Onglets -->
<div class="tabs">
    <a href="<?= BASE_URL ?>/professeur/memoires"
       class="tab <?= !isset($_GET['statut']) ? 'tab-active' : '' ?>">
        Tous
        <span class="tab-count"><?= $stats['total'] ?></span>
    </a>
    <a href="<?= BASE_URL ?>/professeur/memoires?statut=en_attente"
       class="tab <?= ($_GET['statut'] ?? '') === 'en_attente' ? 'tab-active' : '' ?>">
        En attente
        <span class="tab-count tab-count-orange"><?= $stats['en_attente'] ?></span>
    </a>
    <a href="<?= BASE_URL ?>/professeur/memoires?statut=publie"
       class="tab <?= ($_GET['statut'] ?? '') === 'publie' ? 'tab-active' : '' ?>">
        Validés
        <span class="tab-count tab-count-green"><?= $stats['publie'] ?></span>
    </a>
    <a href="<?= BASE_URL ?>/professeur/memoires?statut=refuse"
       class="tab <?= ($_GET['statut'] ?? '') === 'refuse' ? 'tab-active' : '' ?>">
        Refusés
        <span class="tab-count tab-count-red"><?= $stats['refuse'] ?></span>
    </a>
</div>

<div class="card">
    <div class="card-body">

        <div class="search-bar">
            <input
                type="text"
                data-search="true"
                data-table="profMemoiresTable"
                placeholder="Rechercher par titre ou étudiant..."
            >
        </div>

        <?php if (empty($memoires)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-book-open fa-3x"></i>
                <p>Aucun mémoire dans cette catégorie.</p>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table id="profMemoiresTable">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Étudiant</th>
                            <th>Filière · Niveau</th>
                            <th>Soumis le</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($memoires as $m): ?>
                            <tr>
                                <td data-label="Titre">
                                    <?= htmlspecialchars($m['titre']) ?>
                                </td>
                                <td data-label="Étudiant">
                                    <?= htmlspecialchars($m['auteur_prenom'] . ' ' . $m['auteur_nom']) ?>
                                </td>
                                <td data-label="Filière · Niveau">
                                    <?= htmlspecialchars($m['filiere'] ?? '—') ?>
                                    <?php if (!empty($m['niveau'])): ?>
                                        · <?= htmlspecialchars($m['niveau']) ?>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Soumis le">
                                    <?= date('d/m/Y', strtotime($m['date_soumission'])) ?>
                                </td>
                                <td data-label="Statut">
                                    <?php
                                    $statuts = [
                                        'en_attente' => ['label' => 'En attente', 'class' => 'badge-orange'],
                                        'publie'     => ['label' => 'Publié',     'class' => 'badge-green'],
                                        'refuse'     => ['label' => 'Refusé',     'class' => 'badge-red'],
                                    ];
                                    $st = $statuts[$m['statut']] ?? ['label' => $m['statut'], 'class' => 'badge-gray'];
                                    ?>
                                    <span class="badge <?= $st['class'] ?>">
                                        <?= $st['label'] ?>
                                    </span>
                                </td>
                                <td data-label="Actions">
                                    <div class="actions-group">
                                        <a href="<?= BASE_URL ?>/professeur/validation/<?= $m['id_memoire'] ?>"
                                           class="btn btn-sm btn-outline">
                                            <i class="fa-solid fa-eye"></i>
                                            Voir plus
                                        </a>
                                    </div>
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
$title   = 'Mes mémoires';
require_once ROOT_PATH . '/app/views/layouts/main.php';
?>