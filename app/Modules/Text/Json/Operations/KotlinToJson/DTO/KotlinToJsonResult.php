<?php

namespace App\Modules\Text\Json\Operations\KotlinToJson\DTO;

class KotlinToJsonResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $jsonContent,
        public readonly array $errors = []
    ) {}
}