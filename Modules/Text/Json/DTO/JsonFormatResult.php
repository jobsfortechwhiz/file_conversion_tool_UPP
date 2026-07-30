<?php

namespace App\Modules\Text\Json\DTO;

class JsonFormatResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $formattedContent,
        public readonly array $errors = []
    ) {
    }
}