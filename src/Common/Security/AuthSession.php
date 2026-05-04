<?php

namespace App\Common\Security;

class AuthSession {
    public static function isLogged(): bool {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['auth']);
    }

    public static function isAdmin(): bool {
        return self::isLogged() && $_SESSION['auth']['role'] === 'admin';
    }

    public static function requireLogin(): void {
        if (!self::isLogged()) {
            header('Location: index.php?route=auth.login');
            exit;
        }
    }

    public static function requireAdmin(): void {
        self::requireLogin();
        if (!self::isAdmin()) {
            die("Acceso denegado: Se requieren permisos de administrador.");
        }
    }
}