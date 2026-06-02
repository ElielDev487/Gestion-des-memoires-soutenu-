<?php
// Nouveau fichier qu'on avait pas rée
require_once __DIR__ . '/../TestCase.php';

final class SessionTest extends BaseTest {
    public function testFlashMessageIsStoredAndRetrievedOnce(): void {
        Session::flash('success', 'Ceci est un message de test.');

        $flash = Session::getFlash();

        $this->assertSame([
            'type' => 'success',
            'message' => 'Ceci est un message de test.',
        ], $flash);

        $this->assertNull(Session::getFlash());
    }

    public function testSetAndGetSessionValue(): void {
        Session::set('test_key', 'test_value');

        $this->assertSame('test_value', Session::get('test_key'));
    }
}
