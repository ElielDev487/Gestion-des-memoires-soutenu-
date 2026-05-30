<?php
// File : app/models/Etudiant.php
// Gestion des étudiants en base de données

class Etudiant {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Retourne tous les étudiants avec leur parcours académique
     */
    public function getAll(): array {
        $stmt = $this->db->query(
            'SELECT e.id_etudiant, e.matricule, e.nom, e.prenom, e.telephone,
                    u.email, i.id_inscription, i.type_etudiant, i.peut_soumettre,
                    f.nom_filiere, n.libelle AS niveau, c.nom_centre,
                    a.libelle AS annee_academique, nd.libelle AS niveau_diplome
             FROM etudiant e
             JOIN utilisateur u ON u.id_utilisateur = e.id_utilisateur
             LEFT JOIN inscription i ON i.id_etudiant = e.id_etudiant
             LEFT JOIN filiere f ON f.id_filiere = i.id_filiere
             LEFT JOIN niveau n ON n.id_niveau = i.id_niveau
             LEFT JOIN centre c ON c.id_centre = i.id_centre
             LEFT JOIN annee_academique a ON a.id_annee_academique = i.id_annee_academique
             LEFT JOIN niveau nd ON nd.id_niveau = i.niveau_diplome
             ORDER BY e.nom ASC, e.prenom ASC'
        );
        return $stmt->fetchAll();
    }

    /**
     * Recherche d'étudiants par matricule, nom ou prénom
     * Retourne un tableau de résultats
     */
    public function search(string $q): array {
        $stmt = $this->db->prepare(
            'SELECT e.id_etudiant, e.matricule, e.nom, e.prenom, e.telephone,
                    u.email, i.id_inscription, i.type_etudiant, i.peut_soumettre,
                    f.nom_filiere, n.libelle AS niveau, c.nom_centre,
                    a.libelle AS annee_academique, nd.libelle AS niveau_diplome
             FROM etudiant e
             JOIN utilisateur u ON u.id_utilisateur = e.id_utilisateur
             LEFT JOIN inscription i ON i.id_etudiant = e.id_etudiant
             LEFT JOIN filiere f ON f.id_filiere = i.id_filiere
             LEFT JOIN niveau n ON n.id_niveau = i.id_niveau
             LEFT JOIN centre c ON c.id_centre = i.id_centre
             LEFT JOIN annee_academique a ON a.id_annee_academique = i.id_annee_academique
             LEFT JOIN niveau nd ON nd.id_niveau = i.niveau_diplome
             WHERE e.matricule LIKE ? OR e.nom LIKE ? OR e.prenom LIKE ?'
        );
        $kw = '%' . $q . '%';
        $stmt->execute([$kw, $kw, $kw]);
        return $stmt->fetchAll();
    }

    /**
     * Retourne un étudiant par son matricule
     */
    public function findByMatricule(string $matricule): ?array {
        $stmt = $this->db->prepare(
            'SELECT id_etudiant, matricule
             FROM etudiant
             WHERE matricule = ?
             LIMIT 1'
        );
        $stmt->execute([trim($matricule)]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Crée un nouvel étudiant et retourne l'id inséré
     */
    public function create(array $data): int {
        $stmt = $this->db->prepare(
            'INSERT INTO etudiant (matricule, nom, prenom, telephone, id_utilisateur)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['matricule'],
            $data['nom'],
            $data['prenom'],
            $data['telephone'] ?? null,
            $data['id_utilisateur'],
        ]);
        return (int) $this->db->lastInsertId();
    }
}
