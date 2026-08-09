<?php

namespace App\Modules\Text\Json\Operations\GoToJson\DTO;

class GoToJsonResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $jsonContent,
        public readonly array $errors = []
    ) {}
}