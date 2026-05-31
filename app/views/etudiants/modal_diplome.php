<?php
// File : app/views/etudiants/modal_diplome.php
// Modale de diplôme pour les étudiants
?>

<div id="modalDiplomeOverlay" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>
                <i class="fa-solid fa-certificate"></i>
                Diplômer un étudiant
            </h3>
            <button type="button" class="modal-close" onclick="closeDiplomeModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="modal-body">
            <p>
                Vous allez enregistrer le diplôme obtenu pour <strong id="diplomeStudentName"></strong>.
            </p>
            <form id="diplomeForm" method="post">
                <div class="form-row">
                    <label>Niveau du diplôme</label>
                    <select id="niveauDiplome" name="niveau_diplome" required>
                        <option value="">Sélectionnez un niveau</option>
                        <?php foreach ($niveaux as $n): ?>
                            <option value="<?= $n['id_niveau'] ?>"><?= htmlspecialchars($n['libelle']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeDiplomeModal()">
                        Annuler
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Enregistrer le diplôme
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openDiplomeModal(id, name) {
        const overlay = document.getElementById('modalDiplomeOverlay');
        const title = document.getElementById('diplomeStudentName');
        const form = document.getElementById('diplomeForm');

        title.textContent = name;
        form.action = BASE_URL + '/de/etudiants/diplomer/' + id;
        overlay.classList.add('open');
    }

    function closeDiplomeModal() {
        document.getElementById('modalDiplomeOverlay').classList.remove('open');
    }

    document.getElementById('modalDiplomeOverlay').addEventListener('click', function (event) {
        if (event.target === this) {
            closeDiplomeModal();
        }
    });
</script>
