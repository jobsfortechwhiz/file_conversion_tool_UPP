<?php

namespace App\Modules\Text\Json\Operations\Format\DTO;

class JsonFormatResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $formattedContent,
        public readonly array $errors = []
    ) {
    }
}