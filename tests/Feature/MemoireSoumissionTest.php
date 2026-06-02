<?php

require_once __DIR__ . '/../TestCase.php';

final class MemoireSoumissionTest extends BaseTest {
    public function testSoumettreStoresMemoireEnAttente(): void {
        $utilisateurId = $this->createUtilisateur('etudiant_' . uniqid() . '@example.com', 'etudiant');
        $etudiantId = $this->createEtudiant($utilisateurId);
        $filiereId = $this->createFiliere();
        $niveauId  = $this->createNiveau();
        $centreId  = $this->createCentre();
        $anneeId   = $this->createAnnee();
        $inscriptionId = $this->createInscription(
            $etudiantId,
            $filiereId,
            $niveauId,
            $centreId,
            $anneeId,
            'diplome',
            $niveauId,
            true
        );

        $profUtilisateurId = $this->createUtilisateur('prof_' . uniqid() . '@example.com', 'professeur');
        $professeurId = $this->createProfesseur($profUtilisateurId);

        $memoire = new Memoire();
        $memoire->soumettre([
            'titre'          => 'Soumission Test ' . uniqid(),
            'theme'          => 'Test soumission',
            'resume'         => 'Résumé de test',
            'fichier_pdf'    => 'memoire_soumission.pdf',
            'auteur_nom'     => 'Etudiant',
            'auteur_prenom'  => 'Test',
            'id_inscription' => $inscriptionId,
            'id_professeur'  => $professeurId,
            'directeur_nom'  => 'Professeur Test',
        ]);

        $saved = $memoire->getByInscription($inscriptionId);

        $this->assertNotNull($saved);
        $this->assertSame('en_attente', $saved['statut']);
        $this->assertSame($inscriptionId, (int) $saved['id_inscription']);
    }
}
