<?php
// File : app/views/etudiants/modal_diplome.php
// Modale de passage au statut diplômé
// Ouverte via openDiplomeModal(id_inscription, nom_etudiant)
?>

<div id="diplomeOverlay" class="modal-overlay">
    <div class="modal">

        <div class="modal-header">
            <h3>
                <i class="fa-solid fa-certificate"></i>
                Passer diplômé
            </h3>
            <button type="button" class="modal-close" onclick="closeDiplomeModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="modal-body">

            <!-- Nom de l'étudiant -->
            <div class="diplome-student-info">
                <div class="diplome-avatar" id="diplomeAvatar">K</div>
                <div>
                    <p class="diplome-label">Étudiant concerné</p>
                    <strong id="diplomeStudentName">—</strong>
                </div>
            </div>

            <form id="diplomeForm" method="POST">

                <!-- Niveau du diplôme -->
                <div class="form-group">
                    <label for="niveau_diplome">
                        Niveau du diplôme obtenu <span class="required">*</span>
                    </label>
                    <div class="niveau-radio-group">
                        <?php foreach ($niveaux as $n): ?>
                            <label class="niveau-radio-item">
                                <input
                                    type="radio"
                                    name="niveau_diplome"
                                    value="<?= $n['id_niveau'] ?>"
                                    required
                                >
                                <span class="niveau-radio-label">
                                    <?= htmlspecialchars($n['libelle']) ?>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Avertissement -->
                <div class="alert alert-warning">
                    <p>
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        Cette action activera le droit de soumission de mémoire pour cet étudiant.
                    </p>
                </div>

            </form>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeDiplomeModal()">
                Annuler
            </button>
            <button type="button" class="btn btn-primary" onclick="submitDiplome()">
                <i class="fa-solid fa-check"></i>
                Confirmer le diplôme
            </button>
        </div>

    </div>
</div>

<script>
// Ouvre la modale avec les infos de l'étudiant
function openDiplomeModal(id_inscription, nom) {
    const overlay = document.getElementById('diplomeOverlay');
    const nameEl  = document.getElementById('diplomeStudentName');
    const avatar  = document.getElementById('diplomeAvatar');
    const form    = document.getElementById('diplomeForm');

    // Remplir les infos
    nameEl.textContent    = nom;
    avatar.textContent    = nom.charAt(0).toUpperCase();
    form.action           = BASE_URL + '/de/etudiants/diplomer/' + id_inscription;

    // Réinitialiser les radios
    form.querySelectorAll('input[type="radio"]').forEach(r => r.checked = false);

    overlay.classList.add('open');
}

// Ferme la modale
function closeDiplomeModal() {
    document.getElementById('diplomeOverlay').classList.remove('open');
}

// Soumet le formulaire après validation
function submitDiplome() {
    const form    = document.getElementById('diplomeForm');
    const checked = form.querySelector('input[type="radio"]:checked');

    if (!checked) {
        alert('Veuillez sélectionner un niveau de diplôme.');
        return;
    }

    form.submit();
}

// Fermer en cliquant sur l'overlay
document.getElementById('diplomeOverlay').addEventListener('click', function (e) {
    if (e.target === this) closeDiplomeModal();
});
</script>