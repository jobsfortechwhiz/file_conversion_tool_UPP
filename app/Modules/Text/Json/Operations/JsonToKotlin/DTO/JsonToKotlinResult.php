<?php

namespace App\Modules\Text\Json\Operations\JsonToKotlin\DTO;

class JsonToKotlinResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $kotlinContent,
        public readonly array $errors = []
    ) {}
}