<?php
// File : app/controllers/DEController.php
// Dashboard de la Direction des Études

class DEController {

    public function dashboard(): void {
        Auth::requireRole('de');

        $etudiant  = new Etudiant();
        $professeur = new Professeur();
        $memoire   = new Memoire();

        // Stats pour les cards
        $tous          = $etudiant->getAll();
        $stats = [
            'total_etudiants'   => count($tous),
            'total_diplomes'    => count(array_filter($tous, fn($e) => $e['type_etudiant'] === 'diplome')),
            'total_professeurs' => count($professeur->getAll()),
            'total_memoires'    => $memoire->countPublies(),
        ];

        // 5 derniers mémoires archivés
        $derniersMemoires = array_slice($memoire->getAllForDE(), 0, 5);

        require_once ROOT_PATH . '/app/views/de/dashboard.php';
    }
}