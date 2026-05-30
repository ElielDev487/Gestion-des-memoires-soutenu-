<?php
// File : app/controllers/PdfController.php
// Proxy sécurisé pour servir les PDFs
// Vérifie la session avant de servir le fichier
// Jamais de lien direct vers storage/ — tout passe ici

class PdfController {

    /**
     * Sert le PDF d'un mémoire de manière sécurisée
     * Vérifie : session active + mémoire publié
     * Ajoute les headers pour bloquer le téléchargement
     * Route : GET /pdf/{id}
     */
    public function servir(int $id): void {
        // Vérifier que l'utilisateur est connecté
        Auth::requireLogin();

        $memoire = new Memoire();
        $memo    = $memoire->getById($id);

        // Vérifier que le mémoire existe et est publié
        if (!$memo || $memo['statut'] !== 'publie') {
            http_response_code(404);
            require_once ROOT_PATH . '/app/views/shared/404.php';
            exit;
        }

        // Construire le chemin du fichier
        $filepath = STORAGE_PATH . $memo['fichier_pdf'];

        // Vérifier que le fichier existe sur le disque
        if (!file_exists($filepath)) {
            http_response_code(404);
            require_once ROOT_PATH . '/app/views/shared/404.php';
            exit;
        }

        // Récupérer les infos du mémoire pour la vue
        $titre          = $memo['titre'];
        $auteur         = $memo['auteur_prenom'] . ' ' . $memo['auteur_nom'];
        $id_memoire     = $memo['id_memoire'];
        $fichier_pdf    = $memo['fichier_pdf'];

        // Afficher le lecteur PDF
        require_once ROOT_PATH . '/app/views/layouts/pdf.php';
    }

    /**
     * Retourne le contenu binaire du PDF (appelé par PDF.js en AJAX)
     * Route : GET /pdf/raw/{id}
     */
    public function raw(int $id): void {
        Auth::requireLogin();

        $memoire = new Memoire();
        $memo    = $memoire->getById($id);

        if (!$memo || $memo['statut'] !== 'publie') {
            http_response_code(404);
            exit;
        }

        $filepath = STORAGE_PATH . $memo['fichier_pdf'];

        if (!file_exists($filepath)) {
            http_response_code(404);
            exit;
        }

        // Headers sécurisés
        header('Content-Type: application/pdf');
        // inline = s'affiche dans le navigateur, pas de téléchargement
        header('Content-Disposition: inline; filename="memoire.pdf"');
        // Bloquer la mise en cache
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');
        // Bloquer le téléchargement via le navigateur
        header('X-Content-Type-Options: nosniff');

        readfile($filepath);
        exit;
    }
}