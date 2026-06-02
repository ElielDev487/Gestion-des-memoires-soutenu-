<?php

require_once __DIR__ . '/../TestCase.php';

final class EtudiantTest extends BaseTest {
    public function testCreateEtudiantAndGetByUserId(): void {
        $email = 'etudiant_' . uniqid() . '@example.com';
        $password = 'Memoire2025!';
        $utilisateurId = $this->createUtilisateur($email, 'etudiant', $password);
        $etudiantId = $this->createEtudiant($utilisateurId, 'MAT' . uniqid());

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
            'simple',
            null,
            false
        );

        $etudiant = new Etudiant();
        $result = $etudiant->getByUserId($utilisateurId);

        $this->assertNotNull($result);
        $this->assertSame($etudiantId, (int) $result['id_etudiant']);
        $this->assertSame('simple', $result['type_etudiant']);
        $this->assertSame('0', (string) ($result['peut_soumettre'] ? 1 : 0));
    }
}
