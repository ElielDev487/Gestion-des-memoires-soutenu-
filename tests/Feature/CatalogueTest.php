<?php

require_once __DIR__ . '/../TestCase.php';

final class CatalogueTest extends BaseTest {
    public function testGetAllPubliesReturnsArrayAndCountPubliesReturnsInteger(): void {
        $memoire = new Memoire();

        $this->assertIsArray($memoire->getAllPublies([], 10, 0));
        $this->assertIsInt($memoire->countPublies());
    }

    public function testCountPubliesAndSearchWorksAfterArchivingMemoire(): void {
        $utilisateurId = $this->createUtilisateur('prof_' . uniqid() . '@example.com', 'professeur');
        $professeurId = $this->createProfesseur($utilisateurId);
        $filiereId = $this->createFiliere('Filiere ' . uniqid());
        $niveauId  = $this->createNiveau('Niveau ' . uniqid());
        $centreId  = $this->createCentre('Centre ' . uniqid());
        $anneeId   = $this->createAnnee('202' . rand(5, 9) . '-202' . rand(6, 9));

        $memoire = new Memoire();
        $title = 'Titre Test ' . uniqid();
        $memoire->archiver([
            'titre'         => $title,
            'theme'         => 'Test theme',
            'resume'        => 'Résumé de test',
            'fichier_pdf'   => 'memoire_test.pdf',
            'auteur_nom'    => 'Nom',
            'auteur_prenom' => 'Prenom',
            'id_filiere'    => $filiereId,
            'id_niveau'     => $niveauId,
            'id_centre'     => $centreId,
            'id_annee'      => $anneeId,
            'id_professeur' => $professeurId,
            'directeur_nom' => 'Test Directeur',
        ]);

        $result = $memoire->getAllPublies(['q' => 'Titre Test'], 10, 0);

        $this->assertNotEmpty($result);
        $this->assertSame(1, $memoire->countPublies(['q' => 'Titre Test']));
        $this->assertStringContainsString('Titre Test', $result[0]['titre']);
    }
}
