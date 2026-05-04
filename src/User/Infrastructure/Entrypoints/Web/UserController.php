<?php

namespace App\User\Infrastructure\Entrypoints\Web;

use App\User\Application\Ports\CreateUserUseCase;
use App\User\Application\Service\UpdateUserService;
use App\User\Application\Service\DeleteUserService;
use App\User\Application\Ports\GetAllUsersUseCase;
use App\User\Application\Dto\CreateUserCommand;
use App\User\Application\Dto\UpdateUserCommand;
use App\User\Application\Dto\DeleteUserCommand;
use App\User\Application\Dto\GetAllUsersQuery;
use App\User\Domain\Exceptions\UserNotFoundException;
use App\User\Domain\Exceptions\UserAlreadyExistsException;
use App\User\Infrastructure\Entrypoints\Web\Mapper\UserWebMapper;
use App\Common\Utils\SessionFlash;
use App\Common\Security\AuthSession;

class UserController {
    private CreateUserUseCase $createService;
    private UpdateUserService $updateService;
    private DeleteUserService $deleteService;
    private GetAllUsersUseCase $getAllUsersUseCase;

    public function __construct(
        CreateUserUseCase $createService,
        UpdateUserService $updateService,
        DeleteUserService $deleteService,
        GetAllUsersUseCase $getAllUsersUseCase
    ) {
        $this->createService = $createService;
        $this->updateService = $updateService;
        $this->deleteService = $deleteService;
        $this->getAllUsersUseCase = $getAllUsersUseCase;
    }

    public function index(): array {
        AuthSession::requireAdmin();
        $query = new GetAllUsersQuery();
        $users = $this->getAllUsersUseCase->execute($query);
        return UserWebMapper::fromModelsToResponses($users);
    }

    public function store(array $requestData): void {
        try {
            $command = new CreateUserCommand(
                $requestData['name'] ?? '',
                $requestData['email'] ?? '',
                $requestData['password'] ?? '',
                $requestData['role'] ?? 'regular'
            );

            $this->createService->execute($command);
            SessionFlash::set('success', '¡Usuario creado exitosamente. Estado: Pendiente!');
            header("Location: index.php?route=users.create");
            exit;

        } catch (\InvalidArgumentException | UserAlreadyExistsException $e) {
            SessionFlash::set('error', $e->getMessage());
            header("Location: index.php?route=users.create");
            exit;
        }
    }

    public function update(array $requestData): void {
        AuthSession::requireAdmin();
        try {
            $command = new UpdateUserCommand(
                (int)$requestData['id'],
                $requestData['name'],
                $requestData['email'],
                $requestData['role']
            );

            $this->updateService->execute($command);
            SessionFlash::set('success', 'Usuario actualizado correctamente.');
            header("Location: index.php?route=users.index");
            exit;

        } catch (UserNotFoundException | UserAlreadyExistsException | \InvalidArgumentException $e) {
            SessionFlash::set('error', $e->getMessage());
            header("Location: index.php?route=users.edit&id=" . $requestData['id']);
            exit;
        }
    }

    public function destroy(int $id): void {
        AuthSession::requireAdmin();
        
        if ($_SESSION['auth']['id'] === $id) {
            SessionFlash::set('error', 'No puedes eliminar tu propia cuenta.');
            header("Location: index.php?route=users.index");
            exit;
        }

        try {
            $command = new DeleteUserCommand($id);
            $this->deleteService->execute($command);
            SessionFlash::set('success', 'Usuario eliminado para siempre.');
        } catch (UserNotFoundException $e) {
            SessionFlash::set('error', $e->getMessage());
        }
        
        header("Location: index.php?route=users.index");
        exit;
    }
}