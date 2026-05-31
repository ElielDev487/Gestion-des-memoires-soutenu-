<?php
// File : app/models/Etudiant.php
// Gestion des étudiants en base de données

class Etudiant {

    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Retourne tous les étudiants avec leur inscription
     */
    public function getAll(): array {
        $stmt = $this->db->query(
            'SELECT e.id_etudiant, e.matricule, e.nom, e.prenom, e.telephone,
                    i.id_inscription, i.type_etudiant, i.peut_soumettre,
                    f.nom_filiere, n.libelle AS niveau,
                    c.nom_centre, a.libelle AS annee_academique,
                    nd.libelle AS niveau_diplome
             FROM etudiant e
             LEFT JOIN inscription      i  ON i.id_etudiant        = e.id_etudiant
             LEFT JOIN filiere          f  ON f.id_filiere          = i.id_filiere
             LEFT JOIN niveau           n  ON n.id_niveau           = i.id_niveau
             LEFT JOIN centre           c  ON c.id_centre           = i.id_centre
             LEFT JOIN annee_academique a  ON a.id_annee_academique = i.id_annee_academique
             LEFT JOIN niveau           nd ON nd.id_niveau          = i.niveau_diplome
             ORDER BY e.nom ASC'
        );
        return $stmt->fetchAll();
    }

    /**
     * Retourne un étudiant par son id
     */
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare(
            'SELECT e.*, i.id_inscription, i.type_etudiant, i.peut_soumettre,
                    f.nom_filiere, n.libelle AS niveau,
                    c.nom_centre, a.libelle AS annee_academique
             FROM etudiant e
             LEFT JOIN inscription      i  ON i.id_etudiant        = e.id_etudiant
             LEFT JOIN filiere          f  ON f.id_filiere          = i.id_filiere
             LEFT JOIN niveau           n  ON n.id_niveau           = i.id_niveau
             LEFT JOIN centre           c  ON c.id_centre           = i.id_centre
             LEFT JOIN annee_academique a  ON a.id_annee_academique = i.id_annee_academique
             WHERE e.id_etudiant = :id'
        );
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

	/**
	 * Retourne un étudiant par son id_utilisateur
	 * Utilisé dans : dashboard étudiant
	 */
	public function getByUserId(int $id_utilisateur): ?array {
		$stmt = $this->db->prepare(
			'SELECT e.id_etudiant, e.matricule, e.nom, e.prenom,
					i.id_inscription, i.type_etudiant, i.peut_soumettre,
					f.nom_filiere, n.libelle AS niveau,
					c.nom_centre, a.libelle AS annee_academique,
					nd.libelle AS niveau_diplome
			FROM etudiant e
			LEFT JOIN inscription      i  ON i.id_etudiant        = e.id_etudiant
			LEFT JOIN filiere          f  ON f.id_filiere          = i.id_filiere
			LEFT JOIN niveau           n  ON n.id_niveau           = i.id_niveau
			LEFT JOIN centre           c  ON c.id_centre           = i.id_centre
			LEFT JOIN annee_academique a  ON a.id_annee_academique = i.id_annee_academique
			LEFT JOIN niveau           nd ON nd.id_niveau          = i.niveau_diplome
			WHERE e.id_utilisateur = :id_utilisateur'
		);
		$stmt->execute([':id_utilisateur' => $id_utilisateur]);
		$result = $stmt->fetch();
		return $result ?: null;
	}

    /**
     * Crée un étudiant
     * Retourne l'id inséré
     */
    public function create(array $data): int {
        $stmt = $this->db->prepare(
            'INSERT INTO etudiant (matricule, nom, prenom, telephone, id_utilisateur)
             VALUES (:matricule, :nom, :prenom, :telephone, :id_utilisateur)'
        );
        $stmt->execute([
            ':matricule'      => $data['matricule'],
            ':nom'            => $data['nom'],
            ':prenom'         => $data['prenom'],
            ':telephone'      => $data['telephone'] ?? null,
            ':id_utilisateur' => $data['id_utilisateur'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Vérifie si un matricule existe déjà
     * Utilisé avant create pour éviter les doublons
     */
    public function findByMatricule(string $matricule): ?array {
        $stmt = $this->db->prepare(
            'SELECT id_etudiant FROM etudiant WHERE matricule = :matricule'
        );
        $stmt->execute([':matricule' => $matricule]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Recherche d'étudiants par matricule, nom ou prénom
     */
    public function search(string $q): array {
        $stmt = $this->db->prepare(
            'SELECT e.id_etudiant, e.matricule, e.nom, e.prenom, e.telephone,
                    i.id_inscription, i.type_etudiant, i.peut_soumettre,
                    f.nom_filiere, n.libelle AS niveau,
                    c.nom_centre, a.libelle AS annee_academique,
                    nd.libelle AS niveau_diplome
             FROM etudiant e
             LEFT JOIN inscription      i  ON i.id_etudiant        = e.id_etudiant
             LEFT JOIN filiere          f  ON f.id_filiere          = i.id_filiere
             LEFT JOIN niveau           n  ON n.id_niveau           = i.id_niveau
             LEFT JOIN centre           c  ON c.id_centre           = i.id_centre
             LEFT JOIN annee_academique a  ON a.id_annee_academique = i.id_annee_academique
             LEFT JOIN niveau           nd ON nd.id_niveau          = i.niveau_diplome
             WHERE e.matricule LIKE :q1 OR e.nom LIKE :q2 OR e.prenom LIKE :q3
             ORDER BY e.nom ASC'
        );
        $kw = '%' . $q . '%';
        $stmt->execute([':q1' => $kw, ':q2' => $kw, ':q3' => $kw]);
        return $stmt->fetchAll();
    }
}