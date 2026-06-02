<?php

require_once __DIR__ . '/../TestCase.php';

final class AuthTest extends BaseTest {
    public function testIsLoggedInReturnsFalseWhenSessionIsEmpty(): void {
        Session::destroy();

        $this->assertFalse(Auth::isLoggedIn());
    }

    public function testIsLoggedInReturnsTrueWhenUserIsInSession(): void {
        Session::set('id_utilisateur', 42);

        $this->assertTrue(Auth::isLoggedIn());
    }

    public function testRoleReturnsEmptyStringWhenNoRoleIsSet(): void {
        Session::destroy();

        $this->assertSame('', Auth::role());
    }

    public function testRoleReturnsRoleFromSession(): void {
        Session::set('role', 'professeur');

        $this->assertSame('professeur', Auth::role());
    }

    public function testIdReturnsUserIdFromSession(): void {
        Session::set('id_utilisateur', 99);

        $this->assertSame(99, Auth::id());
    }
}
