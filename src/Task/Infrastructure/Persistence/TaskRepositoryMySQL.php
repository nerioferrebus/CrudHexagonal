<?php

namespace App\Task\Infrastructure\Persistence;

use App\Task\Domain\Port\TaskRepositoryInterface;
use App\Task\Domain\Model\Task;
use PDO;

class TaskRepositoryMySQL implements TaskRepositoryInterface {
    private PDO $connection;

    // Recibimos la conexión a la base de datos (PDO)
    public function __construct(PDO $connection) {
        $this->connection = $connection;
    }

    public function save(Task $task): void {
        // Si no tiene ID, es una tarea nueva (INSERT)
        if ($task->getId() === null) {
            $stmt = $this->connection->prepare(
                "INSERT INTO tasks (title, description, completed) VALUES (:title, :description, :completed)"
            );
            $stmt->execute([
                'title' => $task->getTitle(),
                'description' => $task->getDescription(),
                'completed' => $task->isCompleted() ? 1 : 0
            ]);
        } else {
            // Si tiene ID, actualizamos la existente (UPDATE)
            $stmt = $this->connection->prepare(
                "UPDATE tasks SET title = :title, description = :description, completed = :completed WHERE id = :id"
            );
            $stmt->execute([
                'title' => $task->getTitle(),
                'description' => $task->getDescription(),
                'completed' => $task->isCompleted() ? 1 : 0,
                'id' => $task->getId()
            ]);
        }
    }

    public function findById(int $id): ?Task {
        $stmt = $this->connection->prepare("SELECT * FROM tasks WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null; // Si no existe, retornamos null
        }

        // Convertimos los datos de la BD a nuestro Modelo de Dominio
        return new Task(
            (int) $row['id'],
            $row['title'],
            $row['description'],
            (bool) $row['completed']
        );
    }

    public function findAll(): array {
        $stmt = $this->connection->query("SELECT * FROM tasks");
        $tasks = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $tasks[] = new Task(
                (int) $row['id'],
                $row['title'],
                $row['description'],
                (bool) $row['completed']
            );
        }
        
        return $tasks;
    }

    public function delete(int $id): void {
        $stmt = $this->connection->prepare("DELETE FROM tasks WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}