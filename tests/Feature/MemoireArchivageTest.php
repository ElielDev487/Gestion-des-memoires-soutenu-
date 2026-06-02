<?php

require_once __DIR__ . '/../TestCase.php';

final class MemoireArchivageTest extends BaseTest {
    public function testArchiverStoresPublishedMemoire(): void {
        $utilisateurId = $this->createUtilisateur('prof_' . uniqid() . '@example.com', 'professeur');
        $professeurId = $this->createProfesseur($utilisateurId);
        $filiereId = $this->createFiliere();
        $niveauId  = $this->createNiveau();
        $centreId  = $this->createCentre();
        $anneeId   = $this->createAnnee();

        $memoire = new Memoire();
        $title = 'Memoire Archivage ' . uniqid();

        $memoireId = $memoire->archiver([
            'titre'         => $title,
            'theme'         => 'Test archivage',
            'resume'        => 'Resume d archivage de test.',
            'fichier_pdf'   => 'memoire_archivage.pdf',
            'auteur_nom'    => 'Test',
            'auteur_prenom' => 'Auteur',
            'id_filiere'    => $filiereId,
            'id_niveau'     => $niveauId,
            'id_centre'     => $centreId,
            'id_annee'      => $anneeId,
            'id_professeur' => $professeurId,
            'directeur_nom' => 'Professeur Test',
        ]);

        $saved = $memoire->getById($memoireId);

        $this->assertNotNull($saved);
        $this->assertSame($title, $saved['titre']);
        $this->assertSame('publie', $saved['statut']);
        $this->assertSame('Test', $saved['auteur_nom']);
        $this->assertSame('Auteur', $saved['auteur_prenom']);
    }
}
