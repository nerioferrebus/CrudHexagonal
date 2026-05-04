<?php

namespace App\Task\Application\UseCase;

use App\Task\Application\Port\CreateTaskUseCase;
use App\Task\Domain\Port\TaskRepositoryInterface;
use App\Task\Domain\Model\Task;

class CreateTaskService implements CreateTaskUseCase {
    private TaskRepositoryInterface $repository;

    // Inyectamos el puerto de salida (Inversión de dependencias)
    public function __construct(TaskRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    public function execute(CreateTaskCommand $command): Task {
        // 1. Crear el modelo de dominio con los datos del Command
        $task = new Task(
            id: null, 
            title: $command->title, 
            description: $command->description, 
            completed: false
        );

        // 2. Guardar usando el Puerto de Salida
        $this->repository->save($task);

        // 3. Retornar el modelo de dominio creado
        return $task;
    }
}