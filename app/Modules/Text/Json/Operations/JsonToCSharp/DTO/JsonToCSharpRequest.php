<?php

namespace App\Modules\Text\Json\Operations\JsonToCSharp\DTO;

class JsonToCSharpRequest
{
    public function __construct(
        public readonly string $content
    ) {
    }
}