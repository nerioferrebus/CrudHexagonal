<?php

namespace App\Common\Utils;

class View {
    public static function render(string $viewPath, array $data = []): void {
        extract($data);
        require __DIR__ . '/../../Infrastructure/Entrypoints/Web/Presentation/Views/' . $viewPath . '.php';
    }

    public static function redirect(string $route): void {
        header("Location: index.php?route=" . $route);
        exit;
    }
}
