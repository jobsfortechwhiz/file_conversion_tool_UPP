<?php

namespace App\Modules\Text\Json\Operations\JsonToGo\DTO;

class JsonToGoResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $goContent,
        public readonly array $errors = []
    ) {}
}