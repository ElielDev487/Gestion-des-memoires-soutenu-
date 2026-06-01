<?php
// File : app/models/Inscription.php
// Gestion des inscriptions étudiantes et du parcours académique

class Inscription {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Crée une inscription associée à un étudiant
     * Retourne l'id inséré ou false si échec
     */
    public function create(int $id_etudiant, int $id_filiere, int $id_niveau,
                           int $id_centre, int $id_annee_academique,
                           string $type_etudiant, ?int $niveau_diplome = null,
                           bool $peut_soumettre = false): int|false {
        $stmt = $this->db->prepare(
            'INSERT INTO inscription (id_etudiant, id_filiere, id_niveau, id_centre,
                                      id_annee_academique, type_etudiant, niveau_diplome,
                                      peut_soumettre)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );

        $stmt->execute([
            $id_etudiant,
            $id_filiere,
            $id_niveau,
            $id_centre,
            $id_annee_academique,
            $type_etudiant,
            $niveau_diplome,
            $peut_soumettre ? 1 : 0,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Crée une inscription pour un étudiant existant
     */
    public function createForEtudiant(int $id_etudiant, int $id_filiere, int $id_niveau,
                                      int $id_centre, int $id_annee_academique,
                                      string $type_etudiant, ?int $niveau_diplome = null,
                                      bool $peut_soumettre = false): int|false {
        return $this->create($id_etudiant, $id_filiere, $id_niveau, $id_centre,
                             $id_annee_academique, $type_etudiant, $niveau_diplome, $peut_soumettre);
    }

    /**
	 * Marque une inscription comme diplômée
	 * Met à jour : type_etudiant, niveau_diplome, peut_soumettre
	 * Retourne true si succès
	 */
	public function diplomer(int $id_inscription, int $niveau_diplome): bool {
		$stmt = $this->db->prepare(
			'UPDATE inscription
			SET type_etudiant  = "diplome",
				niveau_diplome = :niveau_diplome,
				peut_soumettre = TRUE
			WHERE id_inscription = :id_inscription'
		);
		return $stmt->execute([
			':niveau_diplome'  => $niveau_diplome,
			':id_inscription'  => $id_inscription,
		]);
	}

	/**
	 * Désactive le droit de soumission après publication du mémoire
	 * Appelé quand le professeur valide et publie le mémoire
	 */
	public function desactiverSoumission(int $id_inscription): bool {
		$stmt = $this->db->prepare(
			'UPDATE inscription
			SET peut_soumettre = FALSE
			WHERE id_inscription = :id_inscription'
		);
		return $stmt->execute([':id_inscription' => $id_inscription]);
	}
}
