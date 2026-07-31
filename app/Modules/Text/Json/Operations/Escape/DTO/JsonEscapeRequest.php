<?php

namespace App\Modules\Text\Json\Operations\Escape\DTO;

class JsonEscapeRequest
{
    public function __construct(
        public readonly string $content,
        public readonly int $indent = 4
    ) {
    }
}