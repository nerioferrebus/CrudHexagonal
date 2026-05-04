<?php

// 1. Guardia de Seguridad
(function (): void {
    $path = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    $publicBase = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'), '/');
    if ($path !== $publicBase && !str_starts_with($path, $publicBase . '/')) {
        header('Location: ' . $publicBase . '/index.php?route=auth.login');
        exit;
    }
})();

session_start();

// 2. Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../src/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) require $file;
});

// 3. NUEVOS IMPORTS DE LA GUÍA 04 y 05
use App\Common\DependencyInjection;
use App\Common\Utils\View;
use App\User\Application\Dto\LoginCommand;
use App\User\Domain\Exceptions\InvalidCredentialsException;

try {
    // 4. USAMOS EL CONTENEDOR DE DEPENDENCIAS
    $userCtrl = DependencyInjection::getUserController();
    $loginUseCase = DependencyInjection::getLoginUseCase();

    // 6. ENRUTADOR
    $route = $_GET['route'] ?? 'auth.login';
    
    switch ($route) {
        case 'auth.login': 
            View::render('auth/login');
            break;
            
        case 'authenticate': 
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                try {
                    $command = new LoginCommand($_POST['email'] ?? '', $_POST['password'] ?? '');
                    $user = $loginUseCase->execute($command);
                    
                    $_SESSION['auth'] = [
                        'id' => $user->getId(),
                        'name' => $user->getName(),
                        'email' => $user->getEmail(),
                        'role' => $user->getRole()
                    ];
                    
                    View::redirect('home');
                } catch (InvalidCredentialsException $e) {
                    \App\Common\Utils\SessionFlash::set('error', $e->getMessage());
                    View::redirect('auth.login');
                }
            }
            break;
            
        case 'users.create': 
            View::render('users/create');
            break;
            
        case 'users.store': 
            $userCtrl->store($_POST); 
            break;
            
        case 'users.index': 
            $users = $userCtrl->index(); 
            View::render('users/list', ['users' => $users]);
            break;
            
        case 'home': 
            if(!isset($_SESSION['auth'])) {
                View::redirect('auth.login');
            }
            View::render('home');
            break;
            
        case 'auth.logout':
        case 'logout':
            session_destroy();
            View::redirect('auth.login');
            break;

        default: 
            echo "<h1>404 Not Found</h1>";
    }
} catch (Exception $e) { 
    die("<div style='color:red; font-family:sans-serif;'><strong>Error del sistema:</strong> " . $e->getMessage() . "</div>"); 
}