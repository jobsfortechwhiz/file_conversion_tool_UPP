<?php

namespace App\Modules\Text\Json\Operations\Unescape\DTO;

class JsonUnescapeResult
{
    public function __construct(
       public readonly bool $success,
        public readonly string $UnescapedContent,
        public readonly array $errors = []
    ) {
    }
}