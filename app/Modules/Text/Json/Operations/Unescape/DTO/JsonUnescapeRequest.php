<?php

namespace App\Modules\Text\Json\Operations\Unescape\DTO;

class JsonUnescapeRequest
{
    public function __construct(
        public readonly string $content,
        public readonly int $indent = 4
    ) {
    }
}