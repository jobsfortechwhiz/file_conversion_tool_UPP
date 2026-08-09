<?php

namespace App\Modules\Text\Json\Operations\JsonToPhp\DTO;

class JsonToPhpResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $phpContent,
        public readonly array $errors = []
    ) {}
}