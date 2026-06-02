<?php

require_once __DIR__ . '/../TestCase.php';

final class AuthLoginTest extends BaseTest {
    public function testFindByEmailReturnsStoredUser(): void {
        $email = 'test_' . uniqid() . '@example.com';
        $password = 'Secret123!';
        $this->createUtilisateur($email, 'etudiant', $password);

        $utilisateur = new Utilisateur();
        $user = $utilisateur->findByEmail($email);

        $this->assertNotNull($user);
        $this->assertSame($email, $user['email']);
        $this->assertSame('etudiant', $user['role']);
        $this->assertTrue(password_verify($password, $user['mot_de_passe']));
    }
}
