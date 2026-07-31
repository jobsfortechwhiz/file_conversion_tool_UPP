<?php

namespace App\Modules\Text\Json\Operations\Minify\DTO;

class JsonMinifyResult
{
 public function __construct(
        public readonly bool $success,
        public readonly string $minifiedContent,
        public readonly array $errors = []
    ) {
    }
}