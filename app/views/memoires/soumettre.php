<?php
// File : app/views/memoires/soumettre.php
// Formulaire de soumission de mémoire par l'étudiant diplômé

ob_start();
?>

<div class="page-header">
    <h1><?= isset($memoireExistant) ? 'Resoumettre mon mémoire' : 'Soumettre mon mémoire' ?></h1>
    <p>
        <?= htmlspecialchars($etudiantData['nom_filiere'] ?? '') ?>
        · <?= htmlspecialchars($etudiantData['niveau'] ?? '') ?>
        · <?= htmlspecialchars($etudiantData['nom_centre'] ?? '') ?>
        · <?= htmlspecialchars($etudiantData['annee_academique'] ?? '') ?>
    </p>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <?php foreach ($errors as $e): ?>
            <p><?= htmlspecialchars($e) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h3>
            <i class="fa-solid fa-file-arrow-up"></i>
            Informations du mémoire
        </h3>
    </div>
    <div class="card-body">

        <?php if (isset($memoireExistant)): ?>
            <div class="alert alert-warning">
                <p>
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    Vous êtes en train de resoumettre votre mémoire suite à un refus. Vous pouvez modifier tous les champs.
                </p>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <p>
                    <i class="fa-solid fa-circle-info"></i>
                    Votre mémoire sera soumis à votre professeur directeur pour validation avant publication.
                </p>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/etudiant/soumettre" enctype="multipart/form-data">

            <!-- Titre -->
            <div class="form-group">
                <label for="titre">
                    Titre du mémoire <span class="required">*</span>
                </label>
                <input
                    type="text"
                    id="titre"
                    name="titre"
                    placeholder="Titre complet de votre mémoire"
                    value="<?= htmlspecialchars($_POST['titre'] ?? $memoireExistant['titre'] ?? '') ?>"
                    required
                >
            </div>

            <!-- Thème -->
            <div class="form-group">
                <label for="theme">
                    Thème <span class="required">*</span>
                    <span class="optional">— domaine de votre mémoire</span>
                </label>
                <input
                    type="text"
                    id="theme"
                    name="theme"
                    placeholder="Ex : Intelligence Artificielle, Droit Pénal..."
                    value="<?= htmlspecialchars($_POST['theme'] ?? $memoireExistant['theme'] ?? '') ?>"
                    required
                >
            </div>

            <!-- Professeur directeur -->
            <div class="form-group">
                <label>
                    Professeur directeur
                    <span class="optional">— optionnel, laissez vide si inconnu</span>
                </label>
                <input
                    type="text"
                    id="prof_search"
                    placeholder="Taper le nom du professeur pour rechercher..."
                    autocomplete="off"
                >
                <div id="prof_results" class="autocomplete-dropdown" style="display:none"></div>
                <input
                    type="hidden"
                    id="id_professeur"
                    name="id_professeur"
                    value="<?= htmlspecialchars($_POST['id_professeur'] ?? $memoireExistant['id_professeur'] ?? '') ?>"
                >
                <input
                    type="text"
                    name="directeur_nom_libre"
                    id="directeur_nom_libre"
                    style="display:none"
                    value="<?= htmlspecialchars($_POST['directeur_nom_libre'] ?? $memoireExistant['directeur_nom'] ?? '') ?>"
                >
                <div id="prof_selected" class="selected-tag" style="display:none">
                    <span id="prof_selected_label"></span>
                    <button type="button" onclick="clearProf()">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>

            <!-- Résumé -->
            <div class="form-group">
                <label for="resume">
                    Résumé <span class="optional">(facultatif)</span>
                </label>
                <textarea
                    id="resume"
                    name="resume"
                    placeholder="Résumé de votre mémoire (500 mots maximum)..."
                    rows="5"
                ><?= htmlspecialchars($_POST['resume'] ?? $memoireExistant['resume'] ?? '') ?></textarea>
            </div>

            <!-- Upload PDF -->
            <div class="form-group">
                <label>
                    Fichier PDF <span class="required">*</span>
                    <span class="optional">(10 Mo max.)</span>
                </label>
                <div class="upload-zone" onclick="document.getElementById('fichier_pdf').click()">
                    <i class="fa-solid fa-file-pdf fa-2x" style="color: var(--red)"></i>
                    <p id="upload-label">Glissez votre PDF ici ou cliquez pour parcourir</p>
                </div>
                <input
                    type="file"
                    id="fichier_pdf"
                    name="fichier_pdf"
                    accept="application/pdf"
                    style="display:none"
                    onchange="updateUploadLabel(this)"
                    required
                >
            </div>

            <!-- Avertissement -->
            <?php if (!isset($memoireExistant)): ?>
                <div class="alert alert-warning">
                    <p>
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        Une fois soumis, vous pourrez resoumettre si le professeur refuse votre mémoire.
                    </p>
                </div>
            <?php endif; ?>

            <div class="form-actions">
                <a href="<?= BASE_URL ?>/etudiant/dashboard" class="btn btn-outline">
                    <i class="fa-solid fa-xmark"></i>
                    Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-paper-plane"></i>
                    <?= isset($memoireExistant) ? 'Resoumettre mon mémoire' : 'Soumettre mon mémoire' ?>
                </button>
            </div>

        </form>
    </div>
</div>

<script>
function updateUploadLabel(input) {
    const label = document.getElementById('upload-label');
    if (input.files && input.files[0]) {
        label.textContent = '📄 ' + input.files[0].name;
    }
}
</script>

<?php
$content = ob_get_clean();
$title   = 'Soumettre mon mémoire';
require_once ROOT_PATH . '/app/views/layouts/main.php';
?>