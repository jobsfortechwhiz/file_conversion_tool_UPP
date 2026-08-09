<?php

namespace App\Modules\Text\Json\Operations\PhpToJson\DTO;

class PhpToJsonResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $jsonContent,
        public readonly array $errors = []
    ) {}
}