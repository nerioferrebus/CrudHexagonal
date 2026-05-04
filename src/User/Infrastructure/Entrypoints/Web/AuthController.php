<?php

namespace App\User\Infrastructure\Entrypoints\Web;

use App\User\Application\Ports\LoginUseCase;
use App\User\Application\Dto\LoginCommand;
use App\User\Domain\Exceptions\InvalidCredentialsException;
use App\Common\Utils\SessionFlash;
use Exception;

class AuthController {
    private LoginUseCase $loginService;

    public function __construct(LoginUseCase $loginService) {
        $this->loginService = $loginService;
    }

    public function login(array $requestData): void {
        try {
            // 1. Crear el Command con los datos del formulario
            $command = new LoginCommand(
                $requestData['email'] ?? '',
                $requestData['password'] ?? ''
            );

            // 2. Ejecutar el caso de uso de Login
            $user = $this->loginService->execute($command);

            // 3. Si no lanzó excepción, las credenciales son válidas
            // Guardamos los datos mínimos en la sesión (según tu guía)
            $_SESSION['auth'] = [
                'id' => $user->getId(),
                'name' => $user->getName(),
                'role' => $user->getRole()
            ];

            SessionFlash::set('success', '¡Bienvenido de nuevo, ' . $user->getName() . '!');
            header("Location: index.php?route=home");
            exit;

        } catch (InvalidCredentialsException $e) {
            SessionFlash::set('error', $e->getMessage());
            header("Location: index.php?route=auth.login");
            exit;
        } catch (Exception $e) {
            SessionFlash::set('error', 'Error inesperado en el inicio de sesión.');
            header("Location: index.php?route=auth.login");
            exit;
        }
    }

    public function logout(): void {
        unset($_SESSION['auth']);
        session_destroy();
        header("Location: index.php?route=auth.login");
        exit;
    }
}