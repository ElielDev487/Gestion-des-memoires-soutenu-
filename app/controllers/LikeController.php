<?php
// File : app/controllers/LikeController.php
// Gestion des likes sur les mémoires — réponses JSON (AJAX uniquement)

class LikeController {

    /**
     * Toggle like / unlike sur un mémoire
     * Méthode : POST /like/{id}
     * Réponse : JSON { liked: bool, count: int }
     */
    public function toggle(int $id_memoire): void {
        Auth::requireLogin();

        // Vérifier que la requête est bien AJAX
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée.']);
            exit;
        }

        $id_utilisateur = Session::get('id_utilisateur');

        $like  = new Like();
        $liked = $like->toggle($id_memoire, $id_utilisateur);
        $count = $like->countByMemoire($id_memoire);

        header('Content-Type: application/json');
        echo json_encode([
            'liked' => $liked,
            'count' => $count,
        ]);
        exit;
    }
}