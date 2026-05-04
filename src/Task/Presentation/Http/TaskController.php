<?php

namespace App\Task\Presentation\Http;

use App\Task\Application\UseCase\CreateTaskCommand;
use App\Task\Application\Port\CreateTaskUseCase;

class TaskController {
    private CreateTaskUseCase $createTaskUseCase;

    // Inyectamos la interfaz del caso de uso
    public function __construct(CreateTaskUseCase $createTaskUseCase) {
        $this->createTaskUseCase = $createTaskUseCase;
    }

    // Este método recibirá normalmente el $_POST
    public function create(array $requestData): void {
        // 1. Validación básica de los datos de entrada
        if (empty($requestData['title']) || empty($requestData['description'])) {
            echo "Error: El título y la descripción son obligatorios.";
            return;
        }

        // 2. Armamos el Command con los datos limpios
        $command = new CreateTaskCommand(
            $requestData['title'],
            $requestData['description']
        );

        try {
            // 3. Ejecutamos el caso de uso
            $this->createTaskUseCase->execute($command);
            
            // Si todo sale bien, redirigimos o mostramos un mensaje
            echo "¡Tarea creada exitosamente!";
            // header("Location: /tasks"); // Ejemplo de redirección en un entorno real
        } catch (\Exception $e) {
            // Manejo de errores
            echo "Ocurrió un error al intentar crear la tarea: " . $e->getMessage();
        }
    }
}