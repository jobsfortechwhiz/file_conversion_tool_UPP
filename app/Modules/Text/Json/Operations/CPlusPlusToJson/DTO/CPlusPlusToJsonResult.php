<?php

namespace App\Modules\Text\Json\Operations\CPlusPlusToJson\DTO;

class CPlusPlusToJsonResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $jsonContent,
        public readonly array $errors = []
    ) {}
}