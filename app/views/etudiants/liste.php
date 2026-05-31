<?php
// File : app/views/etudiants/liste.php
// Liste des étudiants et formulaire de création pour la Direction des Études

ob_start();
?>

<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1>Étudiants</h1>
            <p>Gérez les comptes étudiants et leur parcours académique</p>
        </div>
        <button class="btn btn-primary" onclick="toggleCreationForm()">
            <i class="fa-solid fa-plus"></i>
            Nouvel étudiant
        </button>
    </div>
</div>

<!-- Formulaire création (masqué par défaut) -->
<div class="card creation-form-card" id="creationFormCard" style="display:none; margin-bottom: 24px;">
    <div class="card-header">
        <h3>
            <i class="fa-solid fa-user-plus"></i>
            Créer un compte étudiant
        </h3>
        <button class="btn btn-outline btn-sm" onclick="toggleCreationForm()">
            <i class="fa-solid fa-xmark"></i>
            Fermer
        </button>
    </div>
    <div class="card-body">

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $e): ?>
                    <p><?= htmlspecialchars($e) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/de/etudiants/creer">

            <!-- Identité -->
            <div class="form-section-title">Informations personnelles</div>

            <div class="form-row">
                <div class="form-group">
                    <label for="prenom">Prénom <span class="required">*</span></label>
                    <input
                        type="text"
                        id="prenom"
                        name="prenom"
                        placeholder="Prénom"
                        value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>"
                        required
                    >
                </div>
                <div class="form-group">
                    <label for="nom">Nom <span class="required">*</span></label>
                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        placeholder="Nom de famille"
                        value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>"
                        required
                    >
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="matricule">Matricule <span class="required">*</span></label>
                    <input
                        type="text"
                        id="matricule"
                        name="matricule"
                        placeholder="Ex : GBE-2024-001"
                        value="<?= htmlspecialchars($_POST['matricule'] ?? '') ?>"
                        required
                    >
                </div>
                <div class="form-group">
                    <label for="telephone">Téléphone <span class="optional">(facultatif)</span></label>
                    <input
                        type="text"
                        id="telephone"
                        name="telephone"
                        placeholder="+229 97 00 00 00"
                        value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>"
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="email">Adresse e-mail <span class="required">*</span></label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="email@universite.bj"
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                    required
                >
            </div>

            <!-- Inscription -->
            <div class="form-section-title" style="margin-top: 20px;">Première inscription</div>

            <div class="form-row">
                <div class="form-group">
                    <label for="id_filiere">Filière <span class="required">*</span></label>
                    <select id="id_filiere" name="id_filiere" required>
                        <option value="">-- Sélectionner --</option>
                        <?php foreach ($filieres as $f): ?>
                            <option
                                value="<?= $f['id_filiere'] ?>"
                                <?= (($_POST['id_filiere'] ?? '') == $f['id_filiere']) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($f['nom_filiere']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="id_niveau">Niveau <span class="required">*</span></label>
                    <select id="id_niveau" name="id_niveau" required>
                        <option value="">-- Sélectionner --</option>
                        <?php foreach ($niveaux as $n): ?>
                            <option
                                value="<?= $n['id_niveau'] ?>"
                                <?= (($_POST['id_niveau'] ?? '') == $n['id_niveau']) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($n['libelle']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="id_centre">Centre <span class="required">*</span></label>
                    <select id="id_centre" name="id_centre" required>
                        <option value="">-- Sélectionner --</option>
                        <?php foreach ($centres as $c): ?>
                            <option
                                value="<?= $c['id_centre'] ?>"
                                <?= (($_POST['id_centre'] ?? '') == $c['id_centre']) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($c['nom_centre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="id_annee_academique">Année académique <span class="required">*</span></label>
                    <select id="id_annee_academique" name="id_annee_academique" required>
                        <option value="">-- Sélectionner --</option>
                        <?php foreach ($annees as $a): ?>
                            <option
                                value="<?= $a['id_annee_academique'] ?>"
                                <?= (($_POST['id_annee_academique'] ?? '') == $a['id_annee_academique']) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($a['libelle']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="alert alert-info">
                <p>
                    <i class="fa-solid fa-circle-info"></i>
                    Mot de passe par défaut : <strong>Memoire2025!</strong> — à communiquer à l'étudiant.
                </p>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-user-plus"></i>
                    Créer le compte
                </button>
            </div>

        </form>
    </div>
</div>

<!-- Liste étudiants -->
<div class="card">
    <div class="card-header">
        <h3>
            <i class="fa-solid fa-users"></i>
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
                placeholder="Rechercher par matricule, nom, prénom..."
            >
        </div>

        <?php if (empty($etudiants)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-user-graduate fa-3x"></i>
                <p>Aucun étudiant enregistré pour l'instant.</p>
                <button class="btn btn-primary" onclick="toggleCreationForm()">
                    Créer le premier étudiant
                </button>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table id="etudiantsTable">
                    <thead>
                        <tr>
                            <th>Matricule</th>
                            <th>Nom complet</th>
                            <th>Filière</th>
                            <th>Niveau</th>
                            <th>Centre</th>
                            <th>Année</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($etudiants as $e): ?>
                            <tr>
                                <td data-label="Matricule">
                                    <span class="matricule-tag">
                                        <?= htmlspecialchars($e['matricule']) ?>
                                    </span>
                                </td>
                                <td data-label="Nom complet">
                                    <div class="student-name">
                                        <div class="student-avatar">
                                            <?= strtoupper(substr($e['prenom'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <strong><?= htmlspecialchars($e['prenom'] . ' ' . $e['nom']) ?></strong>
                                            <?php if (!empty($e['telephone'])): ?>
                                                <span class="student-phone"><?= htmlspecialchars($e['telephone']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Filière">
                                    <?= htmlspecialchars($e['nom_filiere'] ?? '—') ?>
                                </td>
                                <td data-label="Niveau">
                                    <?= htmlspecialchars($e['niveau'] ?? '—') ?>
                                </td>
                                <td data-label="Centre">
                                    <?= htmlspecialchars($e['nom_centre'] ?? '—') ?>
                                </td>
                                <td data-label="Année">
                                    <?= htmlspecialchars($e['annee_academique'] ?? '—') ?>
                                </td>
                                <td data-label="Statut">
                                    <?php if (($e['type_etudiant'] ?? '') === 'diplome'): ?>
                                        <span class="badge badge-green">
                                            <i class="fa-solid fa-certificate"></i>
                                            Diplômé
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-gray">
                                            <i class="fa-solid fa-user"></i>
                                            Simple
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Actions">
                                    <?php if (empty($e['type_etudiant']) || $e['type_etudiant'] === 'simple'): ?>
                                        <?php if (!empty($e['id_inscription'])): ?>
                                            <button
                                                type="button"
                                                class="btn btn-sm"
                                                style="background: var(--orange-bg); color: var(--orange); border: 1px solid var(--orange);"
                                                onclick="openDiplomeModal(
                                                    <?= $e['id_inscription'] ?>,
                                                    '<?= htmlspecialchars($e['prenom'] . ' ' . $e['nom'], ENT_QUOTES) ?>'
                                                )"
                                            >
                                                <i class="fa-solid fa-certificate"></i>
                                                Passer diplômé
                                            </button>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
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

<!-- Modale passage diplômé -->
<?php require_once ROOT_PATH . '/app/views/etudiants/modal_diplome.php'; ?>

<script>
// Affiche / masque le formulaire de création
function toggleCreationForm() {
    const card = document.getElementById('creationFormCard');
    const isVisible = card.style.display !== 'none';
    card.style.display = isVisible ? 'none' : 'block';
    if (!isVisible) {
        card.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}
</script>

<?php
$content = ob_get_clean();
$title   = 'Étudiants';
require_once ROOT_PATH . '/app/views/layouts/main.php';
?>