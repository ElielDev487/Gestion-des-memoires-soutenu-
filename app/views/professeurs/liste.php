<?php
// File : app/views/professeurs/liste.php
// Liste des professeurs et formulaire de création pour le DE

ob_start();
?>

<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1>Professeurs</h1>
            <p>Gérez les comptes professeurs de la plateforme</p>
        </div>
    </div>
</div>

<!-- Formulaire création -->
<div class="card">
    <div class="card-header">
        <h3>
            <i class="fa-solid fa-user-plus"></i>
            Ajouter un professeur
        </h3>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/de/professeurs/creer">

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
                        placeholder="Nom"
                        value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>"
                        required
                    >
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email <span class="required">*</span></label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="email@universite.bj"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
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
                <label for="specialite">Spécialité <span class="optional">(facultatif)</span></label>
                <input
                    type="text"
                    id="specialite"
                    name="specialite"
                    placeholder="Ex : Informatique, Droit, Économie..."
                    value="<?= htmlspecialchars($_POST['specialite'] ?? '') ?>"
                >
            </div>

            <div class="alert alert-info">
                <p>
                    <i class="fa-solid fa-circle-info"></i>
                    Mot de passe par défaut : <strong>Memoire2025!</strong> — à communiquer au professeur.
                </p>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    Créer le compte
                </button>
            </div>

        </form>
    </div>
</div>

<!-- Liste professeurs -->
<div class="card">
    <div class="card-header">
        <h3>
            <i class="fa-solid fa-chalkboard-user"></i>
            Liste des professeurs
            <span class="count-badge"><?= count($professeurs) ?></span>
        </h3>
    </div>
    <div class="card-body">

        <div class="search-bar">
            <input
                type="text"
                data-search="true"
                data-table="professeursTable"
                placeholder="Rechercher par nom ou spécialité..."
            >
        </div>

        <?php if (empty($professeurs)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-chalkboard-user fa-3x"></i>
                <p>Aucun professeur enregistré pour l'instant.</p>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table id="professeursTable">
                    <thead>
                        <tr>
                            <th>Nom complet</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Spécialité</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($professeurs as $p): ?>
                            <tr>
                                <td data-label="Nom complet">
                                    <?= htmlspecialchars($p['prenom'] . ' ' . $p['nom']) ?>
                                </td>
                                <td data-label="Email">
                                    <?= htmlspecialchars($p['email']) ?>
                                </td>
                                <td data-label="Téléphone">
                                    <?= htmlspecialchars($p['telephone'] ?? '—') ?>
                                </td>
                                <td data-label="Spécialité">
                                    <?= htmlspecialchars($p['specialite'] ?? '—') ?>
                                </td>
                                <td data-label="Statut">
                                    <?php if ($p['actif']): ?>
                                        <span class="badge badge-green">Actif</span>
                                    <?php else: ?>
                                        <span class="badge badge-red">Inactif</span>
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

<?php
$content = ob_get_clean();
$title   = 'Professeurs';
require_once ROOT_PATH . '/app/views/layouts/main.php';
?>