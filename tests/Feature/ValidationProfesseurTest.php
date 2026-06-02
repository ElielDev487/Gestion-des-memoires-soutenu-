<?php

require_once __DIR__ . '/../TestCase.php';

final class ValidationProfesseurTest extends BaseTest {
    public function testValiderPublishesMemoireAndRefuserSetsRefusedStatus(): void {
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
        $titre = 'Validation Test ' . uniqid();
        $memoireId = $memoire->soumettre([
            'titre'          => $titre,
            'theme'          => 'Test validation',
            'resume'         => 'Résumé de validation',
            'fichier_pdf'    => 'memoire_validation.pdf',
            'auteur_nom'     => 'Etudiant',
            'auteur_prenom'  => 'Validation',
            'id_inscription' => $inscriptionId,
            'id_professeur'  => $professeurId,
            'directeur_nom'  => 'Professeur Test',
        ]);

        $memoire->valider($memoireId);
        $published = $memoire->getById($memoireId);
        $this->assertSame('publie', $published['statut']);

        $memoireId2 = $memoire->soumettre([
            'titre'          => $titre . ' refuse',
            'theme'          => 'Test validation refuse',
            'resume'         => 'Résumé refusé',
            'fichier_pdf'    => 'memoire_refuse.pdf',
            'auteur_nom'     => 'Etudiant',
            'auteur_prenom'  => 'Validation',
            'id_inscription' => $inscriptionId,
            'id_professeur'  => $professeurId,
            'directeur_nom'  => 'Professeur Test',
        ]);

        $memoire->refuser($memoireId2);
        $refused = $memoire->getById($memoireId2);
        $this->assertSame('refuse', $refused['statut']);
    }
}
