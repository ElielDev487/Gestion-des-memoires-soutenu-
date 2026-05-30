<?php
// File : app/controllers/CommentaireController.php
// Gestion des commentaires sur les mémoires — réponses JSON (AJAX uniquement)

class CommentaireController {

    /**
     * Ajoute un commentaire sur un mémoire
     * Méthode : POST /commentaire/{id}
     * Réponse : JSON { success: bool, commentaire: array }
     */
    public function ajouter(int $id_memoire): void {
        Auth::requireLogin();

        // Vérifier que la requête est bien AJAX
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée.']);
            exit;
        }

        $contenu        = trim($_POST['contenu'] ?? '');
        $id_utilisateur = Session::get('id_utilisateur');

        // Validation
        if (empty($contenu)) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Le commentaire ne peut pas être vide.']);
            exit;
        }

        if (strlen($contenu) > 1000) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Le commentaire ne doit pas dépasser 1000 caractères.']);
            exit;
        }

        // Enregistrement
        $commentaire    = new Commentaire();
        $id_commentaire = $commentaire->ajouter([
            'contenu'        => $contenu,
            'id_memoire'     => $id_memoire,
            'id_utilisateur' => $id_utilisateur,
        ]);

        // Récupérer le commentaire créé avec les infos utilisateur
        $nouveau = $commentaire->getById($id_commentaire);

        // Récupérer le nom de l'auteur depuis la session
        $email = Session::get('email');
        $role  = Session::get('role');

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'commentaire' => [
                'id_commentaire'  => $id_commentaire,
                'contenu'         => htmlspecialchars($contenu),
                'date_commentaire'=> date('d/m/Y à H:i'),
                'email'           => htmlspecialchars($email),
                'role'            => $role,
            ],
        ]);
        exit;
    }
}