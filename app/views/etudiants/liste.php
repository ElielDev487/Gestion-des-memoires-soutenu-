<?php
// File : app/views/etudiants/liste.php
// Liste des étudiants et formulaire de création pour la Direction des Études

ob_start();
?>

<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1>Étudiants</h1>
            <p>Gérez les comptes étudiants et leur parcours académique.</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>
            <i class="fa-solid fa-user-graduate"></i>
            Ajouter un étudiant
        </h3>
    </div>
    <div class="card-body">
        <form action="<?= BASE_URL ?>/de/etudiants/creer" method="post">
            <div class="form-row">
                <label>Matricule</label>
                <input type="text" name="matricule" placeholder="Ex. 2025-001" required>
            </div>
            <div class="form-row">
                <label>Nom</label>
                <input type="text" name="nom" placeholder="Nom" required>
            </div>
            <div class="form-row">
                <label>Prénom</label>
                <input type="text" name="prenom" placeholder="Prénom" required>
            </div>
            <div class="form-row">
                <label>Email</label>
                <input type="email" name="email" placeholder="email@exemple.com" required>
            </div>
            <div class="form-row">
                <label>Téléphone</label>
                <input type="text" name="telephone" placeholder="Téléphone">
            </div>
            <div class="form-row">
                <label>Filière</label>
                <select name="id_filiere" required>
                    <option value="">Sélectionnez une filière</option>
                    <?php foreach ($filieres as $f): ?>
                        <option value="<?= $f['id_filiere'] ?>"><?= htmlspecialchars($f['nom_filiere']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <label>Niveau</label>
                <select name="id_niveau" required>
                    <option value="">Sélectionnez un niveau</option>
                    <?php foreach ($niveaux as $n): ?>
                        <option value="<?= $n['id_niveau'] ?>"><?= htmlspecialchars($n['libelle']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <label>Centre</label>
                <select name="id_centre" required>
                    <option value="">Sélectionnez un centre</option>
                    <?php foreach ($centres as $c): ?>
                        <option value="<?= $c['id_centre'] ?>"><?= htmlspecialchars($c['nom_centre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <label>Année académique</label>
                <select name="id_annee_academique" required>
                    <option value="">Sélectionnez une année</option>
                    <?php foreach ($annees as $a): ?>
                        <option value="<?= $a['id_annee_academique'] ?>"><?= htmlspecialchars($a['libelle']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    Créer l'étudiant
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>
            <i class="fa-solid fa-list"></i>
            Liste des étudiants
            <span class="count-badge"><?= count($etudiants) ?></span>
        </h3>
    </div>
    <div class="card-body">
        <div class="search-bar">
            <input
                type="text"
                data-search="true"
                data-table="etudiantsTable"
                placeholder="Rechercher par matricule, nom ou prénom..."
            >
        </div>

        <?php if (empty($etudiants)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-user-graduate fa-3x"></i>
                <p>Aucun étudiant enregistré pour l'instant.</p>
                <p>Ajoutez un nouvel étudiant en remplissant le formulaire ci-dessus.</p>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table id="etudiantsTable">
                    <thead>
                        <tr>
                            <th>Matricule</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Téléphone</th>
                            <th>Filière</th>
                            <th>Niveau</th>
                            <th>Centre</th>
                            <th>Année</th>
                            <th>Statut</th>
                            <th>Diplôme</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($etudiants as $e): ?>
                            <tr>
                                <td data-label="Matricule"><?= htmlspecialchars($e['matricule']) ?></td>
                                <td data-label="Nom"><?= htmlspecialchars($e['nom']) ?></td>
                                <td data-label="Prénom"><?= htmlspecialchars($e['prenom']) ?></td>
                                <td data-label="Téléphone"><?= htmlspecialchars($e['telephone'] ?? '—') ?></td>
                                <td data-label="Filière"><?= htmlspecialchars($e['nom_filiere'] ?? '—') ?></td>
                                <td data-label="Niveau"><?= htmlspecialchars($e['niveau'] ?? '—') ?></td>
                                <td data-label="Centre"><?= htmlspecialchars($e['nom_centre'] ?? '—') ?></td>
                                <td data-label="Année"><?= htmlspecialchars($e['annee_academique'] ?? '—') ?></td>
                                <td data-label="Statut">
                                    <?php if ($e['type_etudiant'] === 'diplome'): ?>
                                        <span class="badge badge-green">Diplômé</span>
                                    <?php else: ?>
                                        <span class="badge badge-gray">Simple</span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Diplôme">
                                    <?= htmlspecialchars($e['niveau_diplome'] ?? '—') ?>
                                </td>
                                <td data-label="Actions">
                                    <?php if (empty($e['type_etudiant']) || $e['type_etudiant'] === 'simple'): ?>
                                        <?php if (!empty($e['id_inscription'])): ?>
                                            <button
                                                type="button"
                                                class="btn btn-primary btn-sm"
                                                onclick="openDiplomeModal(<?= $e['id_inscription'] ?>, '<?= htmlspecialchars($e['prenom'] . ' ' . $e['nom'], ENT_QUOTES) ?>')"
                                            >
                                                <i class="fa-solid fa-certificate"></i>
                                                Diplômer
                                            </button>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge badge-green">OK</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/views/etudiants/modal_diplome.php'; ?>

<?php
$content = ob_get_clean();
$title   = 'Étudiants';
require_once ROOT_PATH . '/app/views/layouts/main.php';
?>
