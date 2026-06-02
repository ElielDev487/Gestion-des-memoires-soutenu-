<?php
// Nouveau fichier qu'on avait pas crée : TestCase.php à la racine de test
// file : tests/TestCase.php
use PHPUnit\Framework\TestCase as PHPUnitTestCase;

abstract class BaseTest extends PHPUnitTestCase {
    protected PDO $db;

    protected function setUp(): void {
        parent::setUp();
        $this->db = Database::getInstance()->getConnection();
        $this->db->beginTransaction();
        Session::start();
    }

    protected function tearDown(): void {
        if ($this->db->inTransaction()) {
            $this->db->rollBack();
        }

        $_SESSION = [];
        parent::tearDown();
    }

    protected function createUtilisateur(string $email, string $role = 'etudiant', string $password = 'Password123!'): int {
        $stmt = $this->db->prepare(
            'INSERT INTO utilisateur (email, mot_de_passe, role) VALUES (?, ?, ?)'
        );
        $stmt->execute([
            $email,
            password_hash($password, PASSWORD_DEFAULT),
            $role,
        ]);

        return (int) $this->db->lastInsertId();
    }

    protected function createFiliere(string $nom = null): int {
        $nom = $nom ?? 'Filiere ' . uniqid();
        $stmt = $this->db->prepare('INSERT INTO filiere (nom_filiere) VALUES (?)');
        $stmt->execute([$nom]);
        return (int) $this->db->lastInsertId();
    }

    protected function createNiveau(string $libelle = null): int {
        $libelle = $libelle ?? 'Niveau ' . uniqid();
        $stmt = $this->db->prepare('INSERT INTO niveau (libelle) VALUES (?)');
        $stmt->execute([$libelle]);
        return (int) $this->db->lastInsertId();
    }

    protected function createCentre(string $nom = null): int {
        $nom = $nom ?? 'Centre ' . uniqid();
        $stmt = $this->db->prepare('INSERT INTO centre (nom_centre) VALUES (?)');
        $stmt->execute([$nom]);
        return (int) $this->db->lastInsertId();
    }

    protected function createAnnee(string $libelle = null): int {
        $libelle = $libelle ?? '202' . rand(5, 9) . '-202' . rand(6, 9);
        $stmt = $this->db->prepare('INSERT INTO annee_academique (libelle) VALUES (?)');
        $stmt->execute([$libelle]);
        return (int) $this->db->lastInsertId();
    }

    protected function createProfesseur(int $id_utilisateur, string $nom = 'Jean', string $prenom = 'Dupont'): int {
        $stmt = $this->db->prepare(
            'INSERT INTO professeur (nom, prenom, telephone, specialite, id_utilisateur) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $nom,
            $prenom,
            '0600000000',
            'Test',
            $id_utilisateur,
        ]);
        return (int) $this->db->lastInsertId();
    }

    protected function createEtudiant(int $id_utilisateur, string $matricule = null): int {
        $matricule = $matricule ?? 'MAT' . uniqid();
        $stmt = $this->db->prepare(
            'INSERT INTO etudiant (matricule, nom, prenom, telephone, id_utilisateur) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $matricule,
            'Test',
            'Etudiant',
            '0600000000',
            $id_utilisateur,
        ]);
        return (int) $this->db->lastInsertId();
    }

    protected function createInscription(int $id_etudiant, int $id_filiere, int $id_niveau, int $id_centre, int $id_annee, string $type = 'simple', ?int $niveau_diplome = null, bool $peut_soumettre = false): int {
        $stmt = $this->db->prepare(
            'INSERT INTO inscription (id_etudiant, id_filiere, id_niveau, id_centre, id_annee_academique, type_etudiant, niveau_diplome, peut_soumettre) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $id_etudiant,
            $id_filiere,
            $id_niveau,
            $id_centre,
            $id_annee,
            $type,
            $niveau_diplome,
            $peut_soumettre ? 1 : 0,
        ]);
        return (int) $this->db->lastInsertId();
    }
}
