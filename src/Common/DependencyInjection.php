<?php

namespace App\Common;

use PDO;
use App\Infrastructure\Adapters\Persistence\MySQL\Config\Connection;
use App\Infrastructure\Adapters\Persistence\MySQL\Mapper\UserPersistenceMapper;
use App\Infrastructure\Adapters\Persistence\MySQL\Repository\UserRepositoryMySQL;
use App\User\Application\Service\CreateUserService;
use App\User\Application\Service\UpdateUserService;
use App\User\Application\Service\DeleteUserService;
use App\User\Application\Service\LoginService;
use App\User\Application\Service\GetAllUsersService;
use App\User\Infrastructure\Entrypoints\Web\UserController;

class DependencyInjection {
    private static ?PDO $pdo = null;
    private static ?UserRepositoryMySQL $userRepository = null;

    public static function getPdo(): PDO {
        if (self::$pdo === null) {
            $connection = new Connection('localhost', 3306, 'crud_usuarios', 'root', '', 'utf8mb4');
            self::$pdo = $connection->createPdo();
        }
        return self::$pdo;
    }

    public static function getUserRepository(): UserRepositoryMySQL {
        if (self::$userRepository === null) {
            self::$userRepository = new UserRepositoryMySQL(self::getPdo(), new UserPersistenceMapper());
        }
        return self::$userRepository;
    }

    public static function getCreateUserUseCase(): CreateUserService {
        return new CreateUserService(self::getUserRepository());
    }

    public static function getUpdateUserUseCase(): UpdateUserService {
        return new UpdateUserService(self::getUserRepository());
    }

    public static function getDeleteUserUseCase(): DeleteUserService {
        return new DeleteUserService(self::getUserRepository());
    }

    public static function getLoginUseCase(): LoginService {
        return new LoginService(self::getUserRepository());
    }

    public static function getGetAllUsersUseCase(): GetAllUsersService {
        return new GetAllUsersService(self::getUserRepository());
    }

    public static function getUserController(): UserController {
        return new UserController(
            self::getCreateUserUseCase(),
            self::getUpdateUserUseCase(),
            self::getDeleteUserUseCase(),
            self::getGetAllUsersUseCase()
        );
    }
}
