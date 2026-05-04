<?php
declare(strict_types=1);

namespace App\Infrastructure\Adapters\Persistence\MySQL\Repository;

use App\User\Application\Ports\Out\SaveUserPort;
use App\User\Application\Ports\Out\UpdateUserPort;
use App\User\Application\Ports\Out\GetUserByIdPort;
use App\User\Application\Ports\Out\GetUserByEmailPort;
use App\User\Application\Ports\Out\GetAllUsersPort;
use App\User\Application\Ports\Out\DeleteUserPort;
use App\User\Application\Ports\UserRepositoryInterface;
use App\Infrastructure\Adapters\Persistence\MySQL\Mapper\UserPersistenceMapper;
use App\User\Domain\Model\UserModel;
use PDO;
use RuntimeException;

final class UserRepositoryMySQL implements 
    UserRepositoryInterface,
    SaveUserPort,
    UpdateUserPort,
    GetUserByIdPort,
    GetUserByEmailPort,
    GetAllUsersPort,
    DeleteUserPort
{
    private PDO $pdo;
    private UserPersistenceMapper $mapper;

    public function __construct(PDO $pdo, UserPersistenceMapper $mapper)
    {
        $this->pdo = $pdo;
        $this->mapper = $mapper;
    }

    public function save(UserModel $user): UserModel
    {
        $dto = $this->mapper->fromModelToDto($user);

        $sql = 'INSERT INTO users (
                    name, email, password, role, status, created_at, updated_at
                ) VALUES (
                    :name, :email, :password, :role, :status, NOW(), NOW()
                )';

        $statement = $this->pdo->prepare($sql);
        $result = $statement->execute(array(
            ':name'     => $dto->name(),
            ':email'    => $dto->email(),
            ':password' => $dto->password(),
            ':role'     => $dto->role(),
            ':status'   => $dto->status(),
        ));

        if (!$result) {
            $errorInfo = $statement->errorInfo();
            throw new RuntimeException('Error executing INSERT: ' . $errorInfo[2]);
        }

        $lastInsertId = (int) $this->pdo->lastInsertId();
        
        $savedUser = $this->getById($lastInsertId);
        if ($savedUser === null) {
            throw new RuntimeException('The user could not be recovered after save.');
        }

        return $savedUser;
    }

    public function update(UserModel $user): UserModel
    {
        $dto = $this->mapper->fromModelToDto($user);

        if ($dto->id() === null) {
            throw new RuntimeException('Cannot update a user without an ID.');
        }

        $sql = 'UPDATE users
                SET name = :name,
                    email = :email,
                    password = :password,
                    role = :role,
                    status = :status,
                    updated_at = NOW()
                WHERE id = :id';

        $statement = $this->pdo->prepare($sql);
        $result = $statement->execute(array(
            ':id'       => $dto->id(),
            ':name'     => $dto->name(),
            ':email'    => $dto->email(),
            ':password' => $dto->password(),
            ':role'     => $dto->role(),
            ':status'   => $dto->status(),
        ));

        if (!$result) {
            $errorInfo = $statement->errorInfo();
            throw new RuntimeException('Error executing UPDATE: ' . $errorInfo[2]);
        }

        $updatedUser = $this->getById($dto->id());
        if ($updatedUser === null) {
            throw new RuntimeException('The user could not be recovered after update.');
        }

        return $updatedUser;
    }

    public function getById(int $userId): ?UserModel
    {
        $sql = 'SELECT id, name, email, password, role, status, created_at, updated_at
                FROM users
                WHERE id = :id
                LIMIT 1';

        $statement = $this->pdo->prepare($sql);
        $statement->execute(array(
            ':id' => $userId,
        ));

        $row = $statement->fetch(PDO::FETCH_ASSOC);
        if ($row === false) {
            return null;
        }

        return $this->mapper->fromRowToModel($row);
    }

    public function getByEmail(string $email): ?UserModel
    {
        $sql = 'SELECT id, name, email, password, role, status, created_at, updated_at
                FROM users
                WHERE email = :email
                LIMIT 1';

        $statement = $this->pdo->prepare($sql);
        $statement->execute(array(
            ':email' => $email,
        ));

        $row = $statement->fetch(PDO::FETCH_ASSOC);
        if ($row === false) {
            return null;
        }

        return $this->mapper->fromRowToModel($row);
    }

    /**
     * @return UserModel[]
     */
    public function getAll(): array
    {
        $sql = 'SELECT id, name, email, password, role, status, created_at, updated_at
                FROM users
                ORDER BY name ASC';

        $statement = $this->pdo->query($sql);
        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

        return $this->mapper->fromRowsToModels($rows);
    }

    public function delete(int $userId): void
    {
        $sql = 'DELETE FROM users WHERE id = :id';
        $statement = $this->pdo->prepare($sql);
        $statement->execute(array(
            ':id' => $userId,
        ));
    }
}