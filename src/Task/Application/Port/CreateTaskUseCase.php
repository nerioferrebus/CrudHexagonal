<?php

namespace App\Task\Application\Port;

use App\Task\Application\UseCase\CreateTaskCommand;
use App\Task\Domain\Model\Task;

interface CreateTaskUseCase {
    public function execute(CreateTaskCommand $command): Task;
}