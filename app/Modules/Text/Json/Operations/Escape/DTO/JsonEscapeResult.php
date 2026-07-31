<?php

namespace App\Modules\Text\Json\Operations\Escape\DTO;

class JsonEscapeResult
{
    public function __construct(
       public readonly bool $success,
        public readonly string $escapedContent,
        public readonly array $errors = []
    ) {
    }
}