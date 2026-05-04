<?php

namespace App\Task\Application\UseCase;

class CreateTaskCommand {
    public string $title;
    public string $description;

    public function __construct(string $title, string $description) {
        $this->title = $title;
        $this->description = $description;
    }
}