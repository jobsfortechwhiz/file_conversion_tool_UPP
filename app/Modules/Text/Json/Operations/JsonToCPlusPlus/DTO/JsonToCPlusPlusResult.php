<?php

namespace App\Modules\Text\Json\Operations\JsonToCPlusPlus\DTO;

class JsonToCPlusPlusResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $cppContent,
        public readonly array $errors = []
    ) {}
}