<?php

namespace App\User\Infrastructure\Persistence;

use App\User\Application\Ports\UserRepositoryInterface;
use App\User\Domain\Model\UserModel;
use App\User\Infrastructure\Persistence\Mapper\UserMapper;
use PDO;

class UserRepositoryMySQL implements UserRepositoryInterface {
    private PDO $connection;

    public function __construct(PDO $connection) {
        $this->connection = $connection;
    }

    public function findByEmail(string $email): ?UserModel {
        $stmt = $this->connection->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? UserMapper::toDomain($row) : null;
    }

    public function findById(int $id): ?UserModel {
        $stmt = $this->connection->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? UserMapper::toDomain($row) : null;
    }

    public function save(UserModel $user): void {
        $data = [
            'name' => $user->getName(),
            'email' => $user->getEmail(),
            'password' => $user->getPasswordHash(),
            'role' => $user->getRole(),
            'status' => $user->getStatus()
        ];

        if ($user->getId() === null) {
            $sql = "INSERT INTO users (name, email, password, role, status) VALUES (:name, :email, :password, :role, :status)";
        } else {
            $sql = "UPDATE users SET name = :name, email = :email, role = :role, status = :status WHERE id = :id";
            $data['id'] = $user->getId();
        }
        
        $this->connection->prepare($sql)->execute($data);
    }

    public function delete(int $id): void {
        $stmt = $this->connection->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    public function findAll(): array {
        $stmt = $this->connection->query("SELECT * FROM users");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $users = [];
        foreach ($rows as $row) {
            $users[] = UserMapper::toDomain($row);
        }
        return $users;
    }
}