<?php
// File : app/controllers/EtudiantController.php
// Gestion des étudiants par la Direction des Études

class EtudiantController {

    /**
     * Affiche la liste des étudiants et le formulaire de création
     */
    public function liste(): void {
        Auth::requireRole('de');

        $q          = trim($_GET['q'] ?? '');
        $etudiant   = new Etudiant();
        $filiere    = new Filiere();
        $niveau     = new Niveau();
        $centre     = new Centre();
        $annee      = new AnneeAcademique();

        $etudiants = empty($q) ? $etudiant->getAll() : $etudiant->search($q);
        $filieres  = $filiere->getAll();
        $niveaux   = $niveau->getAll();
        $centres   = $centre->getAll();
        $annees    = $annee->getAll();

        require_once ROOT_PATH . '/app/views/etudiants/liste.php';
    }

    /**
     * Création d'un compte étudiant et de son inscription
     */
    public function creer(): void {
        Auth::requireRole('de');

        $errors      = [];
        $matricule   = trim($_POST['matricule'] ?? '');
        $nom         = trim($_POST['nom'] ?? '');
        $prenom      = trim($_POST['prenom'] ?? '');
        $email       = trim($_POST['email'] ?? '');
        $telephone   = trim($_POST['telephone'] ?? '');
        $id_filiere  = filter_var($_POST['id_filiere'] ?? '', FILTER_VALIDATE_INT);
        $id_niveau   = filter_var($_POST['id_niveau'] ?? '', FILTER_VALIDATE_INT);
        $id_centre   = filter_var($_POST['id_centre'] ?? '', FILTER_VALIDATE_INT);
        $id_annee    = filter_var($_POST['id_annee_academique'] ?? '', FILTER_VALIDATE_INT);

        if (empty($matricule)) {
            $errors[] = 'Le matricule est obligatoire.';
        }
        if (empty($nom)) {
            $errors[] = 'Le nom est obligatoire.';
        }
        if (empty($prenom)) {
            $errors[] = 'Le prénom est obligatoire.';
        }
        if (empty($email)) {
            $errors[] = 'L\'email est obligatoire.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'L\'email n\'est pas valide.';
        }
        if ($id_filiere === false) {
            $errors[] = 'La filière est obligatoire.';
        }
        if ($id_niveau === false) {
            $errors[] = 'Le niveau est obligatoire.';
        }
        if ($id_centre === false) {
            $errors[] = 'Le centre est obligatoire.';
        }
        if ($id_annee === false) {
            $errors[] = 'L\'année académique est obligatoire.';
        }

        if (empty($errors)) {
            $utilisateur = new Utilisateur();
            if ($utilisateur->findByEmail($email)) {
                $errors[] = 'Cet email est déjà utilisé.';
            }

            $etudiant = new Etudiant();
            if ($etudiant->findByMatricule($matricule)) {
                $errors[] = 'Ce matricule est déjà utilisé.';
            }
        }

        if (!empty($errors)) {
            Session::flash('error', implode(' ', $errors));
            header('Location: ' . BASE_URL . '/de/etudiants');
            exit;
        }

        $utilisateur = new Utilisateur();
        $motDePasse = password_hash('Memoire2025!', PASSWORD_DEFAULT);
        $id_utilisateur = $utilisateur->create([
            'email'       => $email,
            'mot_de_passe'=> $motDePasse,
            'role'        => 'etudiant',
        ]);

        $etudiant = new Etudiant();
        $id_etudiant = $etudiant->create([
            'matricule'     => $matricule,
            'nom'           => $nom,
            'prenom'        => $prenom,
            'telephone'     => $telephone,
            'id_utilisateur'=> $id_utilisateur,
        ]);

        $inscription = new Inscription();
        $inscription->createForEtudiant(
            $id_etudiant,
            $id_filiere,
            $id_niveau,
            $id_centre,
            $id_annee,
            'simple',
            null,
            false
        );

        Session::flash('success', 'Compte étudiant créé. Mot de passe par défaut : Memoire2025!');
        header('Location: ' . BASE_URL . '/de/etudiants');
        exit;
    }

    /**
     * Passe une inscription au statut diplômé
     */
    public function diplomer(int $id_inscription): void {
        Auth::requireRole('de');

        $niveau_diplome = filter_var($_POST['niveau_diplome'] ?? '', FILTER_VALIDATE_INT);
        if ($niveau_diplome === false) {
            Session::flash('error', 'Le niveau du diplôme est obligatoire.');
            header('Location: ' . BASE_URL . '/de/etudiants');
            exit;
        }

        $inscription = new Inscription();
        if (!$inscription->diplomer($id_inscription, (string) $niveau_diplome)) {
            Session::flash('error', 'Impossible d\'enregistrer le diplôme.');
            header('Location: ' . BASE_URL . '/de/etudiants');
            exit;
        }

        Session::flash('success', 'L\'étudiant a bien été diplômé.');
        header('Location: ' . BASE_URL . '/de/etudiants');
        exit;
    }
}
