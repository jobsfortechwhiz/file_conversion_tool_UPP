<?php

namespace App\Modules\Text\Json\DTO;

class JsonFormatRequest
{
    public function __construct(
        public readonly string $content,
        public readonly int $indent = 4
    ) {
    }
}